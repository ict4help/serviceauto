@extends('layouts.app')

@section('content')

<title>{{ __('general.Items | general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-box-fill"></i> {{ __('general.Items')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('item.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b></a></button>
    </div><hr>
    @include('item.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($items) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.Code') }}</th>
                    <th>{{ __('general.Serial') }}</th>
                    <th>{{ __('general.UM') }}</th>
                    <th>{{ __('general.Price') }}</th>
                    <th>{{ __('general.Stock') }}</th>
                    <th>{{ __('general.Stock_Alert') }}</th>
                    <th>{{ __('general.Stock_Status') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($items) > 0)
                    @foreach ($items as $item)
                        <tr data-entry-id="{{ $item->id }}">
                            <td>{{ $item->id }}</td>
                            <td>{!! Str::limit($item->name, 25) !!}</td>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->serial }}</td>
                            <td>{!! $item->itemUnitMeasure['name'] ?? ''!!}</td>
                            <td>{{ $item->price }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ $item->stock_alert }}</td>
                            @php
                                $difference = $item->qty - $item->stock_alert;
                            @endphp
                            @if ($difference >= 2 && $difference <= 3)
                            <td class="bg-warning text-white">{{ __('general.Warning') }}</td>
                            @elseif ($difference >= 0 && $difference <= 1)
                            <td class="bg-danger text-black">{{ __('general.Alert') }}</td>
                            @else
                            <td>{{ __('general.OK') }}</td>
                            @endif
                            <td>{{ __('general.' . $item->status) }}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('item.show',[$item->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></a>
                                    <a href="{{ route('item.edit',[$item->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></a>
                                    <a href="{{ route('item.copy', $item->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('general.Copy_Confirm')}}');"></i></a>
                                    <form method="POST" action="{{ route('item.destroy',[$item->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><div class="{{ $icondelete }}"></div></button>
                                    </form>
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
@stop

@section('javascripts')

<script type="text/javascript" >

    $('#itemTable').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop