@extends('layouts.app')

@section('content')

<title>{{ __('general.Item') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-box-fill"></i> {{ __('general.Item')}} | {{ __('general.Show') }}</b>
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
    </div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{$item->name}}" id="itemName" class="form-control" aria-label="itemName" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('general.Code') }}</label>
                <input type="text" name="code" value="{{$item->code}}" id="itemCode" class="form-control" aria-label="itemCode" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemSerial">{{ __('general.Serial') }}</label>
                <input type="text" name="serial" value="{{$item->serial}}" id="itemSerial" class="form-control" aria-label="itemSerial" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="vendorID">{{ __('general.Vendor') }}</label>
                    <select class="form-select" name="vendor_id" id="vendorID" aria-label="vendorID" disabled>
                        <option value="" disabled {{ !$item->vendor_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($vendors as $vendor) <option value="{{ $vendor->id }}" {{ $item->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#vendorModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('general.Price') }}</label>
                <input type="number" step="any" min="0" name="price" value="{{$item->price}}" id="priceItem" class="form-control" aria-label="priceItem" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('general.Tax') }} %</label>
                <input type="number" step="any" min="0" name="price" value="{{$item->tax_id}}" id="taxId" class="form-control" aria-label="taxId" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="qtyItem">{{ __('general.QTY') }}</label>
                <input type="number" step="any" min="0" name="qty" value="{{$item->qty}}" id="qtyItem" class="form-control" aria-label="qtyItem" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="locationId">{{ __('general.Location') }}</label>
                    <select class="form-select" name="location_id" id="locationId" aria-label="locationId" disabled>
                        <option value="" disabled {{ !$item->location_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}" {{ $item->location_id == $itemlocation->id ? 'selected' : '' }}>{{ $itemlocation->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#locationModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="unitMeasure">{{ __('general.UnitMeasure') }}</label>
                    <select class="form-select" name="unitmeasure_id" id="unitMeasure" aria-label="unitMeasure" disabled>
                        <option value="" disabled {{ !$item->unitmeasure_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($unitmeasures as $unitmeasure) <option value="{{ $unitmeasure->id }}" {{ $item->unitmeasure_id == $unitmeasure->id ? 'selected' : '' }}>{{ $unitmeasure->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#unitMeasureModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="stockAlert">{{ __('general.Stock_Alert') }}</label>
                <input type="number" step="any" min="0" name="stock_alert" value="{{$item->stock_alert}}" id="stockAlert" class="form-control" aria-label="stockAlert" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" disabled>
                    @php $status1 = ['Active', 'Inactive']; @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $item->status === $status ? 'selected' : '' }}>{{ __('general.' . $status) }}</option>
                    @endforeach            
                </select>
            </div>
        </div>
    </div>
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>

@stop