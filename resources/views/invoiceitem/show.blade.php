@extends('layouts.app')

@section('content')

<title>{{ __('general.InvoiceItem') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.InvoiceItem') }} | {{ __('general.View') }}</b>
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
    </div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="invoiceNumber">{{ __('general.Invoice') }}</label>
                <input type="text" name="invoice_number" value="{{ $invoiceitem->invoice_nr }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('general.Item') }}</label>
                <input type="text" name="item" value="{!! $invoiceitem->invoiceItemID['name'] ?? ''!!}" id="itemName" class="form-control" aria-label="itemName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('general.Code') }}</label>
                <input type="text" name="item_code" value="{{ $invoiceitem->item_code }}" id="itemCode" class="form-control" aria-label="itemCode" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('general.Tax') }}</label>
                <input type="text" name="item_code" value="{{ $invoiceitem->tax_id }}" id="taxId" class="form-control" aria-label="taxId" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('general.Price') }}</label>
                <input type="text" name="price" value="{{ $invoiceitem->price }}" id="priceItem" class="form-control" aria-label="priceItem" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="qtyItem">{{ __('general.QTY') }}</label>
                <input type="text" name="qty" value="{{ $invoiceitem->qty }}" id="qtyItem" class="form-control" aria-label="qtyItem" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="discountItem">{{ __('general.Discount') }}</label>
                <input type="text" name="discount" value="{{ $invoiceitem->discount }}" id="discountItem" class="form-control" aria-label="discountItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="subtotalItem">{{ __('general.Subtotal') }}</label>
                <input type="text" name="totalnet" value="{{ $invoiceitem->totalnet }}" id="subtotalItem" class="form-control" aria-label="subtotalItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="totalItem">{{ __('general.Total') }}</label>
                <input type="text" name="totalbrut" value="{{ $invoiceitem->totalbrut }}" id="totalItem" class="form-control" aria-label="totalItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="vatItem">{{ __('general.VAT') }}</label>
                <input type="text" name="totalvat" value="{{ $invoiceitem->totalvat }}" id="vatItem" class="form-control" aria-label="vatItem" disabled>
            </div>

        </div>
    </div>
            <a href="{{ route('invoiceitem.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>
@stop