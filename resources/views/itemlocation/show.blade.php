@extends('layouts.app')

@section('content')

<title>{{ __('general.Location') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-geo-alt-fill"></i> {{ __('general.ItemLocation')}} | {{ __('general.Show') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-itemlocation"> -->

            <div class="col-sm-6 mb-4">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('general.Name') }}</label>
                <input type="text" name="itemlocation_name" value="{{ $itemlocation->name }}" id="itemLocationName" class="form-control" aria-label="itemLocationName" disabled>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" disabled>
                    <option value="{{ $itemlocation->status }}" selected>{{ $itemlocation->status }}</option>
                    @php $status1 = ['Active', 'Inactive']; @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $itemlocation->status === $status ? 'selected' : '' }}>{{ __('general.' . $status) }}</option>
                    @endforeach 
                </select>
            </div>

        </div>
    </div>

            <a href="{{ route('itemlocation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>
@stop