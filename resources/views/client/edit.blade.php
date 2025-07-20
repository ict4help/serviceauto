@extends('layouts.app')

@section('content')

<title>{{ __('general.Client') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Client')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('client.update', $client->id) }}">
    @csrf
    @method('PUT')

    <div class="row mb-1">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 mb-2"><div class="text-center">{{ __('general.Client') }} {{ __('general.Details') }}</div><hr>
            <div class="border p-2">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="form-label mb-1" for="clientName">{{ __('general.Name') }}</label>
                        <input type="text" name="name" value="{{$client->name}}" id="clientName" class="form-control" aria-label="clientName" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="userID">{{ __('general.User') }}</label>
                        <select class="form-select" name="user_id" id="userID" aria-label="userID" required>
                            <option value="" disabled {{ !$client->user_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                            @foreach($users as $user) <option value="{{ $user->id }}" {{ $client->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }} - {{ $user->username }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" name="phonenumber" value="{{ $client->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="form-label mb-1" for="clientCountry">{{ __('general.Country') }}</label>
                        <input type="text" name="country" value="{{ $client->country }}" id="clientCountry" class="form-control" aria-label="clientCountry" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" name="county" value="{{ $client->county }}" id="countyName" class="form-control" aria-label="countyName" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" name="city" value="{{ $client->city }}" id="cityName" class="form-control" aria-label="cityName" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" name="zip" value="{{ $client->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="emailclient">{{ __('general.Email') }}</label>
                        <input type="text" name="email" value="{{ $client->email }}" id="emailclient" class="form-control" aria-label="emailclient" required>
                    </div>                    
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6"><div class="text-center">{{ __('general.Invoice') }} {{ __('general.Details') }}</div><hr>
            <div class="border p-2 mb-2">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="form-label mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" name="address" value="{{ $client->address }}" id="addressName" class="form-control" aria-label="addressName" required>
                    </div>
                    
                    <div class="col-sm-12 mb-4">
                        <label class="form-label mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" name="website" value="{{ $client->website }}" id="webSite" class="form-control" aria-label="webSite" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $client->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="cuiNr">{{ __('general.CUI_CIF') }}</label>
                        <input type="text" name="cuinr" value="{{ $client->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="norcNr">{{ __('general.NORC_Number') }}</label>
                        <input type="text" name="norcnr" value="{{ $client->norcnr }}" id="norcNr" class="form-control" aria-label="norcNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" name="bank_name" value="{{ $client->bank_name }}" id="bankName" class="form-control" aria-label="bankName" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $client->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="statusClient">{{ __('general.Status') }}</label>&nbsp;</label><i class="bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.User_Update_Status') }}"></i>
                        <select class="form-select" name="status" id="statusClient" aria-label="statusClient" disabled>
                            @php
                                $status1 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $client->status === $status ? 'selected' : '' }}>
                                    {{ __($status) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('client.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>

@endsection