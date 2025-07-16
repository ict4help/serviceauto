@extends('layouts.app')

@section('content')

<title>{{ __('general.Tax') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-percent"></i> {{ __('general.Tax')}}-{{ __('general.VAT')}} | {{ __('general.Edit') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('tax.update', $tax->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxName">{{ __('general.Name') }}</label>
                <input type="text" name="taxname" maxlength="10" minlength="2" value="{{ $tax->taxname }}" id="taxName" class="form-control" aria-label="taxName" placeholder="{{ __('general.Tax_Name_Placeholder') }}" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxRate">{{ __('general.Rate') }}</label>
                <input type="number" name="taxrate" step="any" min="00.00" value="{{ $tax->taxrate }}" id="taxRate" class="form-control" aria-label="taxRate" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="taxStatus" aria-label="taxStatus" required="true">
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $tax->status === $status ? 'selected' : '' }}>
                            {{ __($status) }}
                        </option>
                    @endforeach 
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('tax.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@stop