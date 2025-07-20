<table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($appointments) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead>
        <tr>
            <th>{{ __('general.ID') }}</th>
            <th>{{ __('general.Service') }}</th>
            <th>{{ __('general.Client') }}</th>
            <th>{{ __('general.Vehicle') }}</th>
            <th>{{ __('general.Mechanic') }}</th>
            <th>{{ __('general.Date') }}</th>
            <th>{{ __('general.Status') }}</th>                    
            <th>{{ __('general.Created_By') }}</th>
            <th>{{ __('general.Updated_By') }}</th>
            <th>{{__('general.Options') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($appointments as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                @if($appointment->appointmentServiceID?->id)
                <td><a href="{{ route('service.show',[$appointment->appointmentServiceID->id]) }}" class="text-muted">({{$appointment->appointmentServiceID?->id}}) - {{ $appointment->appointmentServiceID?->id ? __('general.YES') : __('general.NO') }}</a></td>
                @else
                <td class="text-muted">{{ $appointment->appointmentServiceID?->id ? __('general.YES') : __('general.NO') }}</a></td>
                @endif 
                <td>{!! $appointment->clientName['name'] ?? ''!!}</td>
                <td>{!! $appointment->vehicleName['brand'] ?? ''!!} {!! $appointment->vehicleName['model'] ?? ''!!} - {!! $appointment->vehicleName['plate'] ?? ''!!}</td>
                <td>{!! $appointment->mechanicName['name'] ?? ''!!}</td>
                <td>{{ $appointment->appointment_date }}</td>
                <td>{{ __('general.' . $appointment->status) }}</td>
                <td>{!! $appointment->createdName['name'] ?? ''!!}</td>
                <td>{!! $appointment->updatedName['name'] ?? ''!!}</td>
                <td>
                    <a href="{{ route('appointment.show',[$appointment->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></img></a>
                    <form method="POST" action="{{ route('appointment.destroy',[$appointment->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                    @csrf
                    @method ('DELETE')
                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>