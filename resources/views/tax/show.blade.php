@extends('layouts.app')

@section('content')

<title>{{ __('general.Tax') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-percent"></i> {{ __('general.Tax')}}-{{ __('general.VAT')}} | {{ __('general.View') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxName">{{ __('general.Name') }}</label>
                <input type="text" name="taxname" value="{{ $tax->taxname }}" id="taxName" class="form-control" aria-label="taxName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxRate">{{ __('general.Rate') }}</label>
                <input type="text" name="taxrate" value="{{ $tax->taxrate }}" id="taxRate" class="form-control" aria-label="taxRate" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="taxStatus" aria-label="taxStatus" disabled>
                    <option value="{{ $tax->status }}" selected>{{ $tax->status }}</option>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>
            <a href="{{ route('tax.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>
@stop