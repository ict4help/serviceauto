@extends('layouts.app')

@section('content')

<title>{{ __('general.Vehicle') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Vehicle')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('vehicle.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="clientID">{{ __('general.Client') }}</label>
                <select class="form-select" name="client_id" id="clientID" aria-label="clientID" required>
                    <option value="" disabled selected>{{ __('general.Select') }}</option>
                    @foreach($clients as $client) <option value="{{ $client->id }}">{{ $client->name }} - {!! $client->userName['username'] ?? ''!!}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="vehicleBrand">{{ __('general.Brand') }}</label>
                <input type="text" maxlength="45" name="brand" id="vehicleBrand" class="form-control" aria-label="vehicleBrand" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="vehicleModel">{{ __('general.Model') }}</label>
                <input type="text" maxlength="45" name="model" id="vehicleModel" class="form-control" aria-label="vehicleModel" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="vehicleYear">{{ __('general.Year') }}</label>
                <input type="number" step="any" min="1800" max="2999" name="year" id="vehicleYear" class="form-control" aria-label="vehicleYear" required placeholder="max. 4 char.">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="vehicleVIN">{{ __('general.VIN') }}</label>
                <input type="text" name="vin" maxlength="45" id="vehicleVIN" class="form-control" aria-label="vehicleVIN" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="vehiclePlate">{{ __('general.Plate') }}</label>
                <input type="text" maxlength="45" name="plate" id="vehiclePlate" class="form-control" aria-label="vehiclePlate" required placeholder="max. 45 char.">
            </div>

            <!-- <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required="true">
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div> -->

        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('vehicle.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>

@endsection

@section('javascripts')
<script>
  const input = document.getElementById('vehiclePlate');
  // Allow only A-Z and 0-9, and convert to uppercase
  input.addEventListener('input', function () {
    // Convert to uppercase and allow only A-Z, 0-9, and space
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
  });
</script>
@endsection