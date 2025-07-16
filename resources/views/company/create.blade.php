@extends('layouts.app')

@section('content')

<title>{{ __('general.Company') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-buildings-fill"></i> {{ __('general.Company')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('company.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                        <input type="text" maxlength="45" name="name" id="companyName" class="form-control" aria-label="companyName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" maxlength="20" name="vatnr" id="vatNr" class="form-control" aria-label="vatNr" required placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI_CIF') }}</label>
                        <input type="text" maxlength="20" name="cuinr" id="cuiNr" class="form-control" aria-label="cuiNr" required placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="norcNr">{{ __('general.NORC_Number') }}</label>
                        <input type="text" maxlength="20" name="norcnr" id="norcNr" class="form-control" aria-label="norcNr" placeholder="max. 20 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" maxlength="19" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" required placeholder="max. 19 char.">
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyCountry">{{ __('general.Country') }}</label>
                        <input type="text" maxlength="45" name="country" id="companyCountry" class="form-control" aria-label="companyCountry" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" maxlength="45" name="county" id="countyName" class="form-control" aria-label="countyName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" maxlength="45" name="city" id="cityName" class="form-control" aria-label="cityName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" maxlength="15" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" required placeholder="max. 15 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                        <input type="text" maxlength="45" name="email" id="emailCompany" class="form-control" aria-label="emailCompany" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" maxlength="100" name="address" id="addressName" class="form-control" aria-label="addressName" required placeholder="max. 100 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" maxlength="45" name="bank_name" id="bankName" class="form-control" aria-label="bankName" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" maxlength="45" name="bank_account" id="bankAccount" class="form-control" aria-label="bankAccount" required placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" maxlength="100" name="website" id="webSite" class="form-control" aria-label="webSite" required placeholder="max. 100 char.">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('general.Currency') }}</label>
                        <input type="text" name="default_currency" id="defaultCurrency" class="form-control" aria-label="defaultCurrency" required placeholder="EUR, USD...">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('general.Currency_Position') }}</label>
                        <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" required="true">
                            <option value="Before">{{ __('general.Before') }}</option>
                            <option value="After">{{ __('general.After') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="statusCompany">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required="true">
                            <option value="Active">{{ __('general.Active') }}</option>
                            <option value="Inactive">{{ __('general.Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">{{ __('general.Company') }} {{ __('general.Notes') }}<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="companyNote">{{ __('general.Notes') }}</label>
                        <textarea type="textarea" name="note" id="companyNote" class="form-control" aria-label="companyNote" required rows="7" placeholder="{{ __('general.Invoice_Note_Placeholder') }}"></textarea>
                    </div>

                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                        <textarea type="textarea" name="term" id="companyTerm" class="form-control" aria-label="companyTerm" required rows="7" placeholder="{{ __('general.Invoice_Term_Placeholder') }}"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('company.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>
</div>

@endsection