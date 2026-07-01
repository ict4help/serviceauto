@extends('layouts.app')

@section('content')

<title>{{ __('general.Service') }}  {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-tools"></i> {{ __('general.Service')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        @if (Auth::user()->isAdmin() OR Auth::user()->isOffice() OR Auth::user()->isMechanic())
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('service.create')}}">                    
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
        @else
        @endif
    </div><hr>

    <div class="p-3">
        <table id="exampleService" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($services) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Invoice') }}</th>
                    <th>{{ __('general.Appointment') }}</th>
                    <th>{{ __('general.Labour_Hours') }}</th>
                    <th>{{ __('general.Status') }}</th>                    
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($services) > 0)
                    @foreach ($services as $service)
                    
                        <tr data-entry-id="{{ $service->id }}">
                            <td>{{ $service->id }}</td>
                            @if($service->serviceInvoice?->id)
                                @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                                    <td><a href="{{ route('invoice.show',[$service->serviceInvoice->id]) }}" class="text-muted">({{$service->serviceInvoice?->id}}) - {{ $service->serviceInvoice?->id ? __('general.YES') : __('general.NO') }}</a></td>
                                @elseif(Auth::user()->isClient())
                                    <td>
                                        <a href="{{ route('invoice.generatePDF',[$service->serviceInvoice->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}" target="_blank"><i class="bi bi-filetype-pdf"></i></a>
                                    </td>
                                @else
                                @endif
                            @else
                            <td class="text-muted">{{ $service->serviceInvoice?->id ? __('general.YES') : __('general.NO') }}</a></td>
                            @endif                                
                            <td>({{ $service->appointment_id }}) - {{ $service->appointmentID->clientName->name ?? 'N/A' }} - {{ $service->appointmentID->vehicleName->plate ?? 'N/A' }} - {{ $service->appointmentID->mechanicName->name ?? 'N/A' }} - {{ $service->appointmentID->appointment_date ?? 'N/A' }} {{ $service->appointmentID->appointment_time ?? 'N/A' }}</td>
                            <td>{{ $service->labour_hours }}</td>
                            @if($service->status == 'Active')
                            <td class="bg-warning">{{ __('general.' . $service->status) }}</td>
                            @else
                            <td>{{ __('general.' . $service->status) }}</td>
                            @endif
                            <td>{!! $service->createdUserName['name'] ?? ''!!}</td>
                            <td>{!! $service->updatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('service.show',[$service->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></a>
                                    @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                                    <a href="{{ route('service.edit',[$service->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></a>                                    
                                    <form method="POST" action="{{ route('service.destroy',[$service->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}" type="submit"><div class="{{ $icondelete }}"></div></button>
                                    </form>
                                    @else
                                    @endif
                                    @if($service->serviceInvoice?->id)
                                        @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                                            <a href="{{ route('invoice.generatePDF',[$service->serviceInvoice->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}" target="_blank"><i class="bi bi-filetype-pdf"></i></a>
                                        @elseif(Auth::user()->isClient())                                            
                                        @else
                                        @endif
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

    $('#exampleService').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 20, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>
@endsection