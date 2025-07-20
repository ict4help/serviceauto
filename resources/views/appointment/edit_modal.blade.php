<!-- Modal -->
<div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form enctype="multipart/form-data" method="POST" action="{{ route('appointment.update', $appointment->id) }}">
                @csrf
                @method('PUT')
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editAppointmentModalLabel"><i class="bi bi-calendar3-fill"></i> {{ __('general.Appointment')}} |  {{ __('general.Edit')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">            
                <div class="shadow p-2 text-start px-4">
                    <div class="text-start">
                        <div class="row">
                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="companyID">{{ __('general.Company') }}</label>
                                <select name="company_id" id="companyID" class="form-select" aria-label="companyID" required>
                                    <option value="" disabled {{ !$appointment->company_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                                    @foreach($companies as $company) <option value="{{ $company->id }}" {{ $appointment->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>@endforeach
                                </select>
                            </div>

                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="appointmentDate">{{ __('general.Date') }}</label>
                                <input type="text" name="appointment_date" value="{{ $appointment->appointment_date }}" id="appointmentDate" class="form-control" aria-label="appointmentDate" required>
                            </div>

                            <div class="col-sm-6 mb-4">
                                <label class="input-group mb-1" for="appointmentTime" >{{ __('general.Time') }}</label>
                                <input type="time" name="appointment_time" value="{{ $appointment->appointment_time }}" id="appointmentTime" class="form-control" aria-label="appointmentTime" required>
                            </div>

                            <div class="col-sm-6 mb-4">
                                <label class="input-group mb-1" for="appointmentTimeEnd">{{ __('general.Time') }} {{ __('general.End') }}</label>
                                <input type="time" class="form-control" name="appointment_time_end" value="{{ $appointment->appointment_time_end }}" id="appointmentTimeEnd" aria-label="appointmentTimeEnd" required>
                            </div>

                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="clientID">{{ __('general.Client') }}</label>
                                <select name="client_id" id="clientID" class="form-select" aria-label="clientID" required>
                                    <option value="" disabled {{ !$appointment->client_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                                    @foreach($clients as $client) <option value="{{ $client->id }}" {{ $appointment->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>@endforeach
                                </select>
                            </div>

                            <div class="col-sm-12 mb-4" id="clientVechicle">
                                <label class="input-group mb-1" for="vehicleID">{{ __('general.Vehicle') }}</label>
                                <select class="form-select" name="vehicle_id" id="vehicleID" aria-label="vehicleID" required>
                                    <option value="">{{ __('Select an option...') }}</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ $appointment->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year }} {{ $vehicle->vin }} {{ $vehicle->plate }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="mechanicID">{{ __('general.Mechanic') }}</label>
                                <select name="mechanic_id" id="mechanicID" class="form-select" aria-label="mechanicID" required>
                                    <option value="" disabled {{ !$appointment->mechanic_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                                    @foreach($mechanics as $mechanic) <option value="{{ $mechanic->id }}" {{ $appointment->mechanic_id == $mechanic->id ? 'selected' : '' }}>{{ $mechanic->name }}</option>@endforeach
                                </select>
                            </div>

                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="statusAppointment">{{ __('general.Status') }}</label>
                                <select class="form-select" name="status" id="statusAppointment" aria-label="statusAppointment" required>
                                    @php
                                        $status2 = ['Active', 'Inactive'];
                                    @endphp
                                    @foreach ($status2 as $status1)
                                        <option value="{{ $status1 }}" {{ $appointment->status === $status1 ? 'selected' : '' }}>
                                            {{ __('general.' . $status1) }}
                                        </option>
                                    @endforeach            
                                </select>
                            </div>            

                            <div class="col-sm-12 mb-4">
                                <label class="input-group mb-1" for="appointmentNote">{{ __('general.Notes') }}</label>
                                <textarea type="textarea" name="note" maxlength="1000" id="appointmentNote" class="form-control" aria-label="appointmentNote" rows="7">{{ $appointment->note }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div>
                    <button type="submit" class="btn btn-sm btn-success" name="submit">{{ __('general.Submit') }}</button>
                    <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
                </div>
            </form>
                <form method="POST" action="{{ route('appointment.destroy',[$appointment->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                    @csrf
                    @method ('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit"></img>{{ __('general.Delete') }}</button>
                </form>
            </div>
            <div class="container p-2 ms-2"> 
                {{ __('general.Updated_By') }}: {!! $appointment->updatedName['name'] ?? ''!!} - {{ $appointment->updated_at }}
            </div>
        </div>
    </div>
</div>