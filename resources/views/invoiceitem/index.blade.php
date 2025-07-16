@extends('layouts.app')

@section('content')

<title>{{ __('general.InvoiceItem | general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.InvoiceItem')}}</b>
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
    </div><hr>

    <div class="p-3">
        <table id="exampleInvoiceItem" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($invoiceitems) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Invoice') }} {{ __('general.ID') }}</th>
                    <th>{{ __('general.Invoice') }}</th>
                    <th>{{ __('general.Item') }}</th>
                    <th>{{ __('general.Code') }}</th>
                    <th>{{ __('general.Tax') }}</th>
                    <th>{{ __('general.Price') }}</th>
                    <th>{{ __('general.QTY') }}</th>
                    <th>{{ __('general.Discount') }}</th>
                    <th>{{ __('general.Total') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($invoiceitems) > 0)
                    @foreach ($invoiceitems as $invoiceitem)
                    
                        <tr data-entry-id="{{ $invoiceitem->id }}">
                            <td>{{ $invoiceitem->id }}</td>
                            <td>{{ $invoiceitem->invoice_id}}</td>
                            <td>{{ $invoiceitem->invoice_nr}}</td>
                            <td>{!! $invoiceitem->invoiceItemID['name'] ?? ''!!}</td>
                            <td>{{ $invoiceitem->item_code }}</td>
                            <td>{{ $invoiceitem->tax_id }}</td>
                            <td>{{ $invoiceitem->price }}</td>
                            <td>{{ $invoiceitem->qty }}</td>
                            <td>{{ $invoiceitem->discount }}</td>
                            <td>{{ $invoiceitem->totalbrut }}</td>
                            <td>{!! $invoiceitem->invoiceItemUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('invoiceitem.show',[$invoiceitem->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="View"><div class="{{ $iconview }}"></div></img></a>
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

    $('#exampleInvoiceItem').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '20%', targets: 2 }, { width: '20%', targets: 3 }, { width: '6%', targets: 4 }, { width: '6%', targets: 5 }, { width: '6%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop