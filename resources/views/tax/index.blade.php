@extends('layouts.app')

@section('content')

<title>{{ __('general.Tax') }} | {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-percent"></i> {{ __('general.Tax')}}-{{ __('general.VAT')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('tax.create')}}">
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
    </div><hr>

<div class="p-3">
    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($taxes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('ID') }}</th>
                <th>{{ __('general.Name') }}</th>
                <th>{{ __('general.Rate') }}</th>
                <th>{{ __('general.Created_By') }}</th>
                <th>{{ __('general.Updated_By') }}</th>
                <th>{{__('general.Options') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($taxes) > 0)
                @foreach ($taxes as $tax)
                
                    <tr data-entry-id="{{ $tax->id }}">
                        <td>{{ $tax->id }}</td>
                        <td>{{ $tax->taxname }}</td>
                        <td>{{ $tax->taxrate }}</td>
                        <td>{!! $tax->taxUserName['name'] ?? ''!!}</td>
                        <td>{!! $tax->taxUpdatedUserName['name'] ?? ''!!}</td>
                        <td>
                            <div class="input-group">
                                <a href="{{ route('tax.show',[$tax->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                <a href="{{ route('tax.edit',[$tax->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                <form method="POST" action="{{ route('tax.destroy',[$tax->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                @csrf
                                @method ('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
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

@section('javascripts')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('tax.mass_destroy') }}';
    </script>

@endsection