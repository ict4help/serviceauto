@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<title>{{ __('general.Invoice | general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.Invoice')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('invoice.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b></a></button>
    </div><hr>
    @include('invoice.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($invoices) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Company') }}</th>
                    <th>{{ __('general.Client') }}</th>
                    <th>{{ __('general.Service') }}</th>
                    <th>{{ __('general.Invoice_Number') }}</th>
                    <th>{{ __('general.Date') }}</th>
                    <th>{{ __('general.Due_Date') }}</th>
                    <th>{{ __('general.Overdue') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Total') }}</th>
                    <th>{{ __('general.Paid') }}</th>
                    <th>{{ __('general.Created') }}</th>
                    <th>{{ __('general.Updated') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($invoices) > 0)
                    @foreach ($invoices as $invoice)
                    
                        <tr data-entry-id="{{ $invoice->id }}">
                            <td>{{ $invoice->id }}</td>
                            <td><a href="{{ route('company.show',[$invoice->invoiceService->appointmentID->companyName->id]) }}">{!! $invoice->invoiceService->appointmentID->companyName['name'] ?? ''!!}</a></td>
                            <td><a href="{{ route('user.show',[$invoice->invoiceService->appointmentID->clientName->id]) }}">({!! $invoice->invoiceService->appointmentID->clientName['id'] ?? ''!!}) - {!! $invoice->invoiceService->appointmentID->clientName['name'] ?? ''!!}</a></td>
                            <td><a href="{{ route('service.show',[$invoice->service_id]) }}">({{ $invoice->service_id }}) - {!! $invoice->invoiceService->appointmentID->vehicleName['brand'] ?? '' !!}
                                {!! ' ' !!}
                                {!! $invoice->invoiceService->appointmentID->vehicleName['model'] ?? '' !!}
                                {!! ' ' !!}
                                {!! $invoice->invoiceService->appointmentID->vehicleName['plate'] ?? '' !!}</a>
                            </td>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->invoicedate }}</td>
                            <td>{{ $invoice->duedate }}</td>
                            <?php
                            $invoiceduedate = Carbon::parse($invoice->duedate)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($invoiceduedate);
                            ?>
                            @if (($invoice->status != 'Paid' && $invoice->status != 'Calcelled' && $invoice->status != 'Overdue') AND $overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>N/A <i class="bi bi-bell text-success"></i></td>
                            @endif
                            @if ($invoice->total < $invoice->paid)
                            <td class="bg-warning" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="{{__('general.Check_Status_Total_Paid') }}">{{ $invoice->status }}</td>
                            @elseif ($invoice->total > $invoice->paid)
                            <td class="bg-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="{{__('general.Check_Status_Unpaid') }}">{{ $invoice->status }}</td>
                            @elseif ($invoice->total === $invoice->paid && $invoice->status != 'Paid')
                            <td class="bg-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="{{__('general.Check_Status_Paid') }}">{{ $invoice->status }}</td>
                            @else
                            <td>{{ __('general.' . $invoice->status) }}</td>
                            @endif
                            <td>{{ $invoice->total }}</td>
                            <td>{{ $invoice->paid }}</td>
                            <td>{!! $invoice->invoiceUserName['name'] ?? ''!!}</td>
                            <td>{!! $invoice->invoiceUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('invoice.show',[$invoice->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('invoice.edit',[$invoice->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}" target="_blank"><i class="bi bi-filetype-pdf"></i></a>
                                    <a href="{{ route('invoice.cloneInvoice',[$invoice->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Clone')}}" onclick="return confirm('{{__('general.Clone_Confirm')}}');"><i class="bi bi-copy"></i></a>
                                    <form method="POST" action="{{ route('invoice.destroy',[$invoice->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Delete"><div class="{{ $icondelete }}"></div></img></button> 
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