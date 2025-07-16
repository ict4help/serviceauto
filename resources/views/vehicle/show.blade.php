@extends('layouts.app')

@section('content')

<title>{{ __('general.Vehicle') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Vehicle')}} | {{ __('general.View') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>
        
    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="userID">{{ __('general.Client') }}</label>
                <select class="form-select" name="client_id" id="clientID" disabled>
                    @foreach(App\Models\User::active()->role('Client')->get() as $client)
                        <option value="{{ $client->id }}"
                            @if($client->id == $vehicle->clientName->id) selected @endif>
                            {{ $client->name }} - {{ $client->username }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="vehicleBrand">{{ __('general.Brand') }}</label>
                <input type="text" maxlength="45" name="brand" value="{{ $vehicle->brand }}" id="vehicleBrand" class="form-control" aria-label="vehicleBrand" disabled>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="vehicleModel">{{ __('general.Model') }}</label>
                <input type="text" maxlength="45" name="model" value="{{ $vehicle->model }}" id="vehicleModel" class="form-control" aria-label="vehicleModel" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="vehicleYear">{{ __('general.Year') }}</label>
                <input type="number" step="any" min="1800" max="2999" name="year" value="{{ $vehicle->year }}" id="vehicleYear" class="form-control" aria-label="vehicleYear" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="vehicleVIN">{{ __('general.VIN') }}</label>
                <input type="text" name="vin" value="{{ $vehicle->vin }}" id="vehicleVIN" class="form-control" aria-label="vehicleVIN" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="vehiclePlate">{{ __('general.Plate') }}</label>
                <input type="text" maxlength="45" name="plate" value="{{ $vehicle->plate }}" id="vehiclePlate" class="form-control" aria-label="vehiclePlate" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="vehicletatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="vehicletatus" aria-label="vehicletatus" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $vehicle->status === $status ? 'selected' : '' }}>
                            {{ __('general.' . $status) }}
                        </option>
                    @endforeach            
                </select>
            </div>
        </div>
    </div>
            <a href="{{ route('vehicle.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
</div>

@endsection