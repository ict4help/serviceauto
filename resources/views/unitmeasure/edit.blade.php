@extends('layouts.app')

@section('content')

<title>{{ __('general.UnitMeasure') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-map-fill"></i> {{ __('general.UnitMeasure')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('unitmeasure.update', $unitmeasures->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitmeasureName">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{ $unitmeasures->name }}" id="unitmeasureName" class="form-control" aria-label="unitmeasureName" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitMeasureStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="unitMeasureStatus" aria-label="unitMeasureStatus" required>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $unitmeasures->status === $status1 ? 'selected' : '' }}>
                            {{ __('general.' .$status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('unitmeasure.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@stop