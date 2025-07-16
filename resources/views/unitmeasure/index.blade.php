@extends('layouts.app')

@section('content')

<title>{{ __('general.UnitMeasure') }}  {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-map-fill"></i> {{ __('general.UnitMeasure')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('unitmeasure.create')}}">
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
    </div><hr>

<div class="p-3">
    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($unitmeasures) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('general.ID') }}</th>
                <th>{{ __('general.Name') }}</th>
                <th>{{ __('general.Status') }}</th>
                <th>{{ __('general.Created_By') }}</th>
                <th>{{ __('general.Updated_By') }}</th>
                <th>{{__('general.Options') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($unitmeasures) > 0)
                @foreach ($unitmeasures as $unitmeasure)
                
                    <tr data-entry-id="{{ $unitmeasure->id }}">
                        <td>{{ $unitmeasure->id }}</td>
                        <td>{{ $unitmeasure->name }}</td>
                        <td>{{ __('general.' . $unitmeasure->status) }}</td>
                        <td>{!! $unitmeasure->unitMeasureUserName['name'] ?? ''!!}</td>
                        <td>{!! $unitmeasure->unitMeasureUpdatedUserName['name'] ?? ''!!}</td>
                        <td>
                            <div class="input-group">
                                <a href="{{ route('unitmeasure.show',[$unitmeasure->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                <a href="{{ route('unitmeasure.edit',[$unitmeasure->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                <a href="{{ route('unitmeasure.copy', $unitmeasure->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}" onclick="return confirm('{{__('general.Copy_Confirm')}}');"><i class="bi bi-copy"></i></a>
                                <form method="POST" action="{{ route('unitmeasure.destroy',[$unitmeasure->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                @csrf
                                @method ('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"></div></img></button>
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
@stop