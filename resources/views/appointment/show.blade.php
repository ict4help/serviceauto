@extends('layouts.app')

@section('content')

<title>{{ __('general.Appointment') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-buildings-fill"></i> {{ __('general.Appointment')}} | {{ __('general.View') }}</b>
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
    </div><hr>
        
    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="companyID">{{ __('general.Company') }}</label>
                <select name="company_id" id="companyID" class="form-select" aria-label="companyID" disabled>
                    <option value="" disabled {{ !$appointment->company_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                    @foreach($companies as $company) <option value="{{ $company->id }}" {{ $appointment->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="appointmentDate">{{ __('general.Date') }}</label>
                <input type="text" name="appointment_date" value="{{ $appointment->appointment_date }}" id="appointmentDate" class="form-control" aria-label="appointmentDate" disabled>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="appointmentTime" >{{ __('general.Time') }}</label>
                <input type="time" name="appointment_time" value="{{ $appointment->appointment_time }}" id="appointmentTime" class="form-control" aria-label="appointmentTime" disabled>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="appointmentTimeEnd">{{ __('general.Time') }} {{ __('general.End') }}</label>
                <input type="time" class="form-control" name="appointment_time_end" value="{{ $appointment->appointment_time_end }}" id="appointmentTimeEnd" aria-label="appointmentTimeEnd" disabled>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="clientID">{{ __('general.Client') }}</label>
                <select name="client_id" id="clientID" class="form-select" aria-label="clientID" disabled>
                    <option value="" disabled {{ !$appointment->client_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                    @foreach($clients as $client) <option value="{{ $client->id }}" {{ $appointment->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-4 mb-4" id="clientVechicle">
                <label class="input-group mb-1" for="vehicleID">{{ __('general.Vehicle') }}</label>
                <select class="form-select" name="vehicle_id" id="vehicleID" aria-label="vehicleID" disabled>
                    <option value="">{{ __('Select an option...') }}</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ $appointment->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year }} {{ $vehicle->vin }} {{ $vehicle->plate }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="mechanicID">{{ __('general.Mechanic') }}</label>
                <select name="mechanic_id" id="mechanicID" class="form-select" aria-label="mechanicID" disabled>
                    <option value="" disabled {{ !$appointment->mechanic_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                    @foreach($mechanics as $mechanic) <option value="{{ $mechanic->id }}" {{ $appointment->mechanic_id == $mechanic->id ? 'selected' : '' }}>{{ $mechanic->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="statusAppointment">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusAppointment" aria-label="statusAppointment" disabled>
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
                <textarea type="textarea" name="note" maxlength="1000" id="appointmentNote" class="form-control" aria-label="appointmentNote" rows="7" disabled>{{ $appointment->note }}</textarea>
            </div>
        </div>
        <a href="{{ route('appointment.calendar') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>    
</div>

@endsection