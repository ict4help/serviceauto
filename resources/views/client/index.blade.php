@extends('layouts.app')

@section('content')

<title>{{ __('general.Client') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-person-square"></i> {{ __('general.Client')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('client.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
            <table id="exampleClient" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($clients) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                <thead>
                    <tr class="text-bg-secondary">
                        <th>{{ __('general.ID') }}</th>
                        <th>{{ __('general.Client') }}</th>
                        <th>{{ __('general.User') }}</th>
                        <th>{{ __('general.VAT_Number') }}</th>
                        <th>{{ __('general.CUI_CIF') }}</th>
                        <th>{{ __('general.NORC_Number') }}</th>
                        <!-- <th>{{ __('general.Phone_Number') }}</th>
                        <th>{{ __('general.Country') }}</th>
                        <th>{{ __('general.City') }}</th>
                        <th>{{ __('general.ZIP') }}</th>
                        <th>{{ __('general.Email') }}</th>
                        <th>{{ __('general.County/Area') }}</th>
                        <th>{{ __('general.Address') }}</th>
                        <th>{{ __('general.Bank_Name') }}</th>
                        <th>{{ __('general.Bank_Account') }}</th>
                        <th>{{ __('general.Website') }}</th> -->
                        <th>{{ __('general.Status') }}</th>                    
                        <th>{{ __('general.Created_By') }}</th>
                        <th>{{ __('general.Updated_By') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($clients) > 0)
                        @foreach ($clients as $client)
                        
                            <tr data-entry-id="{{ $client->id }}">
                                <td>{{ $client->id }}</td>
                                <td>{{ $client->name }}</td>
                                <td><a href="{{ route('user.edit',[$client->userName->id]) }}">{!! $client->userName['name'] ?? ''!!}</a></td>
                                <td>{{ $client->vatnr }}</td>
                                <td>{{ $client->cuinr }}</td>
                                <td>{{ $client->norcnr }}</td>
                                <!-- <td>{{ $client->phonenumber }}</td>
                                <td>{{ $client->country_id }}</td>
                                <td>{{ $client->city }}</td>
                                <td>{{ $client->zip }}</td>
                                <td>{{ $client->email }}</td>
                                <td>{{ $client->county }}</td>
                                <td>{{ $client->address }}</td>
                                <td>{{ $client->bank_name }}</td>
                                <td>{{ $client->bank_account }}</td>
                                <td>{{ $client->website }}</td> -->
                                <td>{{ $client->status }}</td>                            
                                <td>{!! $client->createdUserName['name'] ?? ''!!}</td>
                                <td>{!! $client->updatedUserName['name'] ?? ''!!}</td>
                                <td>
                                    <div class="input-group">
                                        <a href="{{ route('client.show',[$client->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                        <a href="{{ route('client.edit',[$client->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                        <form method="POST" action="{{ route('client.destroy',[$client->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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
    </div>
</div>

@endsection

@section('javascripts')
<script type="text/javascript" >

    $('#exampleClient').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 50, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>
@endsection