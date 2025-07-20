@extends('layouts.app')

@section('content')

<title>{{ __('general.Client') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Client')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('client.store') }}">
        @csrf

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Client') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="clientName">{{ __('general.Name') }}</label>
                        <input type="text" maxlength="45" name="name" id="clientName" class="form-control" aria-label="clientName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="userID">{{ __('general.User') }}</label>
                        <select class="form-select" name="user_id" id="userID" aria-label="userID" required>
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->username }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" maxlength="19" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" required placeholder="max. 19 char.">
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="clientCountry">{{ __('general.Country') }}</label>
                        <input type="text" maxlength="45" name="country" id="clientCountry" class="form-control" aria-label="clientCountry" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" maxlength="45" name="county" id="countyName" class="form-control" aria-label="countyName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" maxlength="45" name="city" id="cityName" class="form-control" aria-label="cityName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" maxlength="15" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" required placeholder="max. 15 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="emailclient">{{ __('general.Email') }}</label>
                        <input type="text" maxlength="45" name="email" id="emailclient" class="form-control" aria-label="emailclient" required placeholder="max. 45 char.">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">{{ __('general.Invoice') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" maxlength="150" name="address" id="addressName" class="form-control" aria-label="addressName" required placeholder="max. 150 char.">
                    </div>
                                
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" maxlength="150" name="website" id="webSite" class="form-control" aria-label="webSite" required placeholder="max. 150 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" maxlength="20" name="vatnr" id="vatNr" class="form-control" aria-label="vatNr" required placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI_CIF') }}</label>
                        <input type="text" maxlength="20" name="cuinr" id="cuiNr" class="form-control" aria-label="cuiNr" required placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="norcNr">{{ __('general.NORC_Number') }}</label>
                        <input type="text" maxlength="20" name="norcnr" id="norcNr" class="form-control" aria-label="norcNr" required placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" maxlength="45" name="bank_name" id="bankName" class="form-control" aria-label="bankName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" maxlength="45" name="bank_account" id="bankAccount" class="form-control" aria-label="bankAccount" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="statusClient">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusClient" aria-label="statusClient" disabled>
                            <option value="Active">{{ __('general.Active') }}</option>
                            <option value="Inactive">{{ __('general.Inactive') }}</option>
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