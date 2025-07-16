@extends('layouts.app')

@section('content')

<title>{{ __('general.Vehicles') }}  {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-car-front-fill"></i> {{ __('general.Vehicles')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('vehicle.create')}}">
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
        @else
        @endif
    </div><hr>

    <div class="p-3">
        <table id="exampleVehicle" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($vehicles) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Client') }}</th>
                    <th>{{ __('general.Brand') }}</th>
                    <th>{{ __('general.Model') }}</th>
                    <th>{{ __('general.Year') }}</th>
                    <th>{{ __('general.VIN') }}</th>
                    <th>{{ __('general.Plate') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($vehicles) > 0)
                    @foreach ($vehicles as $vehicle)                        
                        <tr data-entry-id="{{ $vehicle->id }}">
                            <td>{{ $vehicle->id }}</td>
                            @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                            <td>
                                <a href="{{ route('user.show',[$vehicle->clientName->id]) }}">{!! $vehicle->clientName['name'] ?? ''!!}</a>
                            </td>
                            @else
                            <td>
                                <a href="{{ route('profile.edit',[$vehicle->clientName->id]) }}">{!! $vehicle->clientName['name'] ?? ''!!}</a>
                            </td>
                            @endif
                            <td>{{ $vehicle->brand }}</td>
                            <td>{{ $vehicle->model }}</td>
                            <td>{{ $vehicle->year }}</td>
                            <td>{{ $vehicle->vin }}</td>
                            <td>{{ $vehicle->plate }}</td>
                            <td>{{ __('general.' . $vehicle->status) }}</td>
                            <td>{!! $vehicle->createdUserName['name'] ?? ''!!}</td>
                            <td>{!! $vehicle->updatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('vehicle.show',[$vehicle->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                                    <a href="{{ route('vehicle.edit',[$vehicle->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <!-- <a href="{{ route('vehicle.edit',[$vehicle->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#{{$vehicle->id}}"><div class="{{ $iconedit }}"></div></img></a> -->
                                    <!-- <a href="#" class="btn btn-sm btn-outline-success edit-vehicle-btn" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}" data-id="{{ $vehicle->id }}" data-brand="{{ $vehicle->brand }}" data-model="{{ $vehicle->model }}" data-year="{{ $vehicle->year }}" data-vin="{{ $vehicle->vin }}" data-plate="{{ $vehicle->plate }}" data-status="{{ $vehicle->status }}" data-client="{{ $vehicle->client_id }}" data-route="{{ route('vehicle.update', $vehicle->id) }}" data-bs-toggle="modal" data-bs-target="#editVehicleModal"><div class="{{ $iconedit }}"></div></a> -->
                                    <form method="POST" action="{{ route('vehicle.destroy',[$vehicle->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    @else
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('javascripts')
<script type="text/javascript" >

    $('#exampleVehicle').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 50, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script>
  document.addEventListener('input', function (e) {
    if (e.target && e.target.id === 'vehiclePlate') {
      e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
    }
  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-vehicle-btn');

    editButtons.forEach(btn => {
        new bootstrap.Tooltip(btn);
    });

    const editModal = document.getElementById('editVehicleModal');

    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        if (!button) return; // safety check

        // Set form action
        document.getElementById('editVehicleForm').action = button.dataset.route;

        // Set input values
        document.getElementById('clientID').value = button.dataset.client || '';
        document.getElementById('vehicleBrand').value = button.dataset.brand || '';
        document.getElementById('vehicleModel').value = button.dataset.model || '';
        document.getElementById('vehicleYear').value = button.dataset.year || '';
        document.getElementById('vehicleVIN').value = button.dataset.vin || '';
        document.getElementById('vehiclePlate').value = button.dataset.plate || '';
        document.getElementById('vehicleStatus').value = button.dataset.status || '';
    });
});
</script>

@endsection