@extends('layouts.app')

@section('content')

<title>{{ __('general.ItemLocation') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-geo-alt-fill"></i> {{ __('general.ItemLocation')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('itemlocation.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-itemlocation"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('general.Name') }}</label>
                <input type="text" name="name" id="itemLocationName" class="form-control" aria-label="itemLocationName" required>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" required>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('itemlocation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>


</div>
@stop