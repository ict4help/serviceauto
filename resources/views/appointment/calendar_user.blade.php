@extends('layouts.app')

@section('content')

<!-- <title>{{ __('general.Appointment') }}  {{ __('general.View') }}</title> -->

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-person-lines-fill"></i> {{ __('general.Appointment')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <div id="openAppointmentModalBtn"></div>
    </div><hr>

    <!-- Modal placeholder -->
    <div class="p-3">
        <div id="modalContainer"></div>
    </div>

    <div class="p-3">
        <div id='calendar'></div>
    </div>    

    <!-- Index placeholder -->
    <div class="p-3">
        @include('appointment.index')
    </div>

</div>
    
@endsection

@section('javascripts')
<script>
    window.AuthUser = {
        isAdmin: @json(Auth::user()->isAdmin()),
        isOffice: @json(Auth::user()->isOffice())
    };

    function canManageAppointments() {
        return window.AuthUser.isAdmin || window.AuthUser.isOffice;
    }
</script>
<script>
    window.translations = {
        forbiddenAccess: @json(__('general.Forbiden_access'))
    };
</script>

<!-- <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js'></script> -->
<script src="{{ url('public/quickadmin/calendar') }}/fullcalendar@_6.1.17_index.global.min.js"></script>
<script>
    // This is triggered by the button for new Appointment
    document.getElementById('openAppointmentModalBtn').addEventListener('click', function() {
        /*if (!canManageAppointments()) {
            alert(window.translations.forbiddenAccess);
            return;
        }*/
        // Use today's date or any date you prefer
        let today = new Date().toISOString().substring(0, 10);
        const baseUrl = "{{ url('') }}";

        fetch(baseUrl + '/appointment/create/' + today)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalContainer').innerHTML = html;

            // Show modal
            var modal = new bootstrap.Modal(document.getElementById('createAppointmentModal'));
            modal.show();

            // Init flatpickr
            flatpickr("#appointmentDate", {
                dateFormat: "Y-m-d",
                defaultDate: today
            });

            // We don't use the time now and let the user to complete
            /*// Optional: default time is now + 30 mins
            let now = new Date();
            now.setMinutes(now.getMinutes() + 30);
            let hour = String(now.getHours()).padStart(2, '0');
            let minute = String(now.getMinutes()).padStart(2, '0');

            document.querySelector('input[name="appointment_time"]').value = `${hour}:${minute}`;

            // Set end time (+30 mins)
            now.setMinutes(now.getMinutes() + 30);
            let endHour = String(now.getHours()).padStart(2, '0');
            let endMinute = String(now.getMinutes()).padStart(2, '0');*/

            // ✅ Clear the time input (if needed)
            document.querySelector('input[name="appointment_time"]').value = '';

            // You can also clear the end time (or auto-fill after start is selected)
            document.querySelector('input[name="appointment_time_end"]').value = '';

            // document.querySelector('input[name="appointment_time_end"]').value = `${endHour}:${endMinute}`;

            // Initialize dropdowns and other modal behavior
            // initializeModalFormListeners();
            requestAnimationFrame(() => {
                initializeModalFormListeners();
            });
        });
    });

    // This is triggered by click on calendar for the Appointment View
    document.addEventListener('DOMContentLoaded', function () {
      var calendarEl = document.getElementById('calendar');
      const baseUrl = "{{ url('') }}";

      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek', // Or timeGridDay/month
        // editable: true,           // 👉 Enables drag & drop and resizing
        // selectable: true,         // 👉 Enables selecting time slots (your 'select' function)
        // eventOverlap: false,
        /*selectable: canManageAppointments(),
        editable: canManageAppointments(),*/        
        selectable: true, // enables selecting time slots
        events: baseUrl + '/appointments-json',
        // events: "{{ url('/appointments-json') }}/",
        eventResizableFromStart: true,
        eventDurationEditable: true,
        slotMinTime: "08:00:00",  // 👈 earliest time shown
        slotMaxTime: "20:00:00",  // optional: latest time shown (e.g. 8 PM)

        eventResize: function(info) {
            const id = info.event.id;
            const start = info.event.start;
            const end = info.event.end;

            fetch("{{ route('appointment.resize') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    id: id,
                    appointment_date: start.toISOString().slice(0, 10),
                    appointment_time: start.toTimeString().slice(0, 5),
                    appointment_time_end: end ? end.toTimeString().slice(0, 5) : null
                })
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert('Failed to update.');
                    info.revert();
                }
            })
            .catch(err => {
                console.error(err);
                info.revert();
            });
        },

        // Handle event drop (rescheduling)
        eventDrop: function(info) {
            let event = info.event;

            // Calculate original duration in milliseconds
            let originalStart = new Date(info.oldEvent.start);
            let originalEnd = new Date(info.oldEvent.end);
            let durationMs = originalEnd - originalStart;

            // New start time
            let newStart = new Date(event.start);
            let newEnd = new Date(newStart.getTime() + durationMs);

            // Format times as HH:mm
            let appointment_time = `${String(newStart.getHours()).padStart(2, '0')}:${String(newStart.getMinutes()).padStart(2, '0')}`;
            let appointment_time_end = `${String(newEnd.getHours()).padStart(2, '0')}:${String(newEnd.getMinutes()).padStart(2, '0')}`;

            fetch(baseUrl + '/appointment/update-date', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: event.id,
                    appointment_date: event.startStr.substring(0, 10),
                    appointment_time: appointment_time,
                    appointment_time_end: appointment_time_end
                })
            })
            .then(response => {
                if (!response.ok) throw new Error('Update failed');
                return response.json();
            })
            .then(data => {
                console.log('Updated successfully:', data);
            })
            .catch(error => {
                console.error('Update failed:', error);
                info.revert(); // Revert the event to original position
            });
        },

        // Optional: prevent overlaps
        eventOverlap: false,

        select: function(info) {
            if (!canManageAppointments()) {
                alert(window.translations.forbiddenAccess);
                return;
            }
            // Load modal HTML with selected date passed
            fetch(baseUrl + '/appointment/create/' + info.startStr.substring(0, 10))
            .then(response => response.text())
            .then(html => {
              document.getElementById('modalContainer').innerHTML = html;

              // ✅ Init Flatpickr on newly loaded input
            flatpickr("#appointmentDate", {
                dateFormat: "Y-m-d",         // yyyy-mm-dd format
                defaultDate: info.dateStr    // auto-set clicked date
            });

            // Used in Android and Windows to change the date by 15 min
            /*flatpickr("#appointmentTime", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                defaultDate: info.event.startStr.substring(11, 16)
            });*/

              // Show modal
              var modal = new bootstrap.Modal(document.getElementById('createAppointmentModal'));
              modal.show();

              // 👉 Initialize the dropdown logic here
                // initializeModalFormListeners();
                  requestAnimationFrame(() => {
                        initializeModalFormListeners();
                    });

              // Wait a bit to ensure DOM is ready, then fill fields
              setTimeout(() => {
                document.querySelector('input[name="appointment_date"]').value = info.startStr.substring(0, 10);
                document.querySelector('input[name="appointment_time"]').value = info.startStr.substring(11, 16);

                let [hour, minute] = info.startStr.substring(11, 16).split(':').map(Number);

                // Add one hour
                // hour = (hour + 0.5) % 24;

                // Add 30 minutes
                minute += 30;
                if (minute >= 60) {
                    minute -= 60;
                    hour = (hour + 1) % 24; // Wrap around after 23
                }

                // Format with leading zeros
                let endHour = String(hour).padStart(2, '0');
                let endMinute = String(minute).padStart(2, '0');

                // Set the end time
                document.querySelector('input[name="appointment_time_end"]').value = `${endHour}:${endMinute}`;
                //document.querySelector('input[name="appointment_time_end"]').value = `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`; // Work the above too

              }, 200);
            });
        },

        eventClick: function(info) {
            /*if (!canManageAppointments()) {
                alert(window.translations.forbiddenAccess);
                return;
            }*/
          // Fetch edit form HTML for the clicked event
          fetch(baseUrl + '/appointment/edit/' + info.event.id)
            .then(response => response.text())
            .then(html => {
                document.getElementById('modalContainer').innerHTML = html;

                // Initialize any needed plugins like flatpickr on inputs
                flatpickr("#appointmentDate", {
                  dateFormat: "Y-m-d",
                  defaultDate: info.event.startStr.substring(0, 10)
                });

                // Used in Android and Windows to change the date by 15 min
                /*flatpickr("#appointmentTime", {
                  enableTime: true,
                  noCalendar: true,
                  dateFormat: "H:i",
                  defaultDate: info.event.startStr.substring(11, 16)
                });*/

                // Show the modal
                var modal = new bootstrap.Modal(document.getElementById('editAppointmentModal'));
                modal.show();

                // Initialize dropdowns or other form logic if needed
                // initializeModalFormListeners();
                requestAnimationFrame(() => {
                    initializeModalFormListeners();
                });
            });
        },

        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        }
      });

      calendar.render();
    });
</script>

<script>
    // Initialize dropdowns or other form logic if needed
    function initializeModalFormListeners() {
        $('#clientID').off('change').on('change', function (e) {
            /*if (!canManageAppointments()) {
                alert(window.translations.forbiddenAccess);
                return;
            }*/
            const clientId = e.target.value;
            const baseUrl = "{{ url('') }}"; // returns something like http://localhost/serviceauto/public

            if (!clientId) {
                $('#vehicleID').empty().append('<option value="">-- Select Vehicle --</option>');
                return;
            }

            // const fullPath = "{{ url('appointment-vehicle-dropdown') }}?client_id=" + clientId;
            const fullPath = baseUrl + '/appointment-vehicle-dropdown?client_id=' + clientId;

            $.get(fullPath, function (data) {
                $('#vehicleID').empty().append('<option value="">-- Select Vehicle --</option>');

                $.each(data, function (index, vehicle) {
                    // let vehicleName = vehicle.brand || vehicle.model || vehicle.year || vehicle.vin || vehicle.plate || 'Unnamed Vehicle'; // This pick only one of them
                    let vehicleName = `${vehicle.brand || ''} ${vehicle.model || ''} ${vehicle.year || ''} ${vehicle.vin || ''} ${vehicle.plate || ''}`.trim(); // This make an array with all
                    if (!vehicleName) vehicleName = 'Unnamed Vehicle';

                    $('#vehicleID').append('<option value="' + vehicle.id + '">' + vehicleName + '</option>');
                });
            }).fail(function() {
                alert('Failed to load vehicles. Check if the route exists and returns JSON.');
            });
        });
    }
</script>


@endsection
