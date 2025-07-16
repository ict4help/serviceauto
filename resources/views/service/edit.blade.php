@extends('layouts.app')

@section('content')

<title>{{ __('general.Service') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-tools"></i> {{ __('general.Service')}} | {{ __('general.Edit') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('service.update', $service->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-8 mb-4">
                <label class="input-group mb-1" for="appointmentID">{{ __('general.Appointment') }}</label>
                <select class="form-select" name="appointment_id" id="appointmentID" aria-label="appointmentID" required>
                    <option value="" disabled {{ !$service->appointment_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                    @foreach($appointments as $appointment) <option value="{{ $appointment->id }}" data-note="{{ $appointment->note }}" {{ $appointment->id == $service->appointment_id ? 'selected' : '' }}>({{ $appointment->id }}) - {{ $appointment->clientName->name ?? 'N/A' }} - {{ $appointment->vehicleName->plate ?? 'N/A' }} - {{ $appointment->mechanicName->name ?? 'N/A' }} - {{ $appointment->appointment_date }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="labourHours">{{ __('general.Labour_Hours') }}</label>
                <input type="number" step="any" value="{{ $service->labour_hours }}" min="0" max="2999" name="labour_hours" id="labourHours" class="form-control" aria-label="labourHours" required>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="statusService">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusService" aria-label="statusService" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $service->status === $status ? 'selected' : '' }}>
                            {{ __('general.' . $status) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="appointmentNote">{{ __('general.Appointment') }} {{ __('general.Notes') }}</label>
                <textarea type="textarea" name="note" maxlength="1000" id="appointmentNote" class="form-control" aria-label="appointmentNote" rows="7" disabled>{{ $service->appointmentID->note ?? 'N/A' }}</textarea>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="serviceNote">{{ __('general.Mechanic') }} / {{ __('general.Service') }} {{ __('general.Notes') }}</label>
                <textarea type="textarea" name="note" maxlength="1000" id="serviceNote" class="form-control" aria-label="serviceNote" rows="7">{{ $service->note ?? 'N/A' }}</textarea>
            </div>

        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <a href="{{ route('service.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>

@endsection

@section('javascripts')
<!-- Based on appointment selection we fill up automaticaly the textarea note -->
<script>
    document.getElementById('appointmentID').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const note = selectedOption.getAttribute('data-note') || 'N/A';
        document.getElementById('appointmentNote').value = note;
    });
</script>
@endsection