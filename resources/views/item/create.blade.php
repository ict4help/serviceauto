@extends('layouts.app')

@section('content')

<title>{{ __('general.Item') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-box-fill"></i> {{ __('general.Item')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('general.Name') }}</label>
                <input type="text" name="name" maxlength="100" id="itemName" class="form-control" aria-label="itemName" required placeholder="max. 100 char.">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('general.Code') }}</label>
                <input type="text" name="code"  maxlength="45" id="itemCode" class="form-control" aria-label="itemCode" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemSerial">{{ __('general.Serial') }}</label>
                <input type="text" name="serial"  maxlength="45" id="itemSerial" class="form-control" aria-label="itemSerial" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="vendorID">{{ __('general.Vendor') }}</label>
                    <select class="form-select" name="vendor_id" id="vendorID" aria-label="vendorID" required>
                        <option value="" disabled selected>{{ __('general.Select') }}</option>
                        @foreach($vendors as $vendor) <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#vendorModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('general.Price') }}</label>
                <input type="number" value="0.00" step="any" min="0" name="price" id="priceItem" class="form-control" aria-label="priceItem" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('general.Tax') }} %</label>
                <select class="form-select" name="tax_id" id="taxId" aria-label="taxId" required="true">
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    @foreach($taxes as $tax) <option value="{{ $tax->taxrate }}">{{ $tax->taxrate }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="qtyItem">{{ __('general.QTY') }}</label>
                <input type="number" value="0.00" step="any" min="0" name="qty" id="qtyItem" class="form-control" aria-label="qtyItem" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="locationId">{{ __('general.Location') }}</label>
                    <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required>
                        <option value="" disabled selected>{{ __('general.Select') }}</option>
                        @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}">{{ $itemlocation->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#locationModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="unitMeasurement">{{ __('general.UnitMeasure') }}</label>
                    <select class="form-select" name="unitmeasure_id" id="unitMeasurement" aria-label="unitMeasurement" required>
                        <option value="" disabled selected>{{ __('general.Select') }}</option>
                        @foreach($unitmeasures as $unitmeasure) <option value="{{ $unitmeasure->id }}">{{ $unitmeasure->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#unitMeasureModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="stockAlert">{{ __('general.Stock_Alert') }}</label>
                <input type="number" value="0.00" step="any" min="0" name="stock_alert" id="stockAlert" class="form-control" aria-label="stockAlert">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="statusItem">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>
        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

    @include('item.item_vendor_modal')
    @include('item.item_location_modal')
    @include('item.item_unitmeasure_modal')

</div>

@stop