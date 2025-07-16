@extends('layouts.app')

@section('content')

<title>{{ __('general.Company') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-buildings-fill"></i> {{ __('general.Company')}} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('company.update', $company->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                        <input type="text" name="name" value="{{ $company->name }}" id="companyName" class="form-control" aria-label="companyName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $company->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI_CIF') }}</label>
                        <input type="text" name="cuinr" value="{{ $company->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="norcNr">{{ __('general.NORC_Number') }}</label>
                        <input type="text" name="norcnr" value="{{ $company->norcnr }}" id="norcNr" class="form-control" aria-label="norcNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" name="phonenumber" value="{{ $company->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyCountry">{{ __('general.Country') }}</label>
                        <input type="text" name="country" value="{{ $company->country }}" id="companyCountry" class="form-control" aria-label="companyCountry" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" name="county" value="{{ $company->county }}" id="countyName" class="form-control" aria-label="countyName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" name="city" value="{{ $company->city }}" id="cityName" class="form-control" aria-label="cityName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" name="zip" value="{{ $company->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                        <input type="text" name="email" value="{{ $company->email }}" id="emailCompany" class="form-control" aria-label="emailCompany" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" name="address" value="{{ $company->address }}" id="addressName" class="form-control" aria-label="addressName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" name="bank_name" value="{{ $company->bank_name }}" id="bankName" class="form-control" aria-label="bankName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $company->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" name="website" value="{{ $company->website }}" id="webSite" class="form-control" aria-label="webSite" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('general.Currency') }}</label>
                        <input type="text" name="default_currency" value="{{ $company->default_currency }}" id="defaultCurrency" class="form-control" aria-label="defaultCurrency" required placeholder="EUR, USD...">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('general.Currency_Position') }}</label>
                        <!-- <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" required="true">
                            <option value="Before">{{ __('general.Before') }}</option>
                            <option value="After">{{ __('general.After') }}</option>
                        </select> -->
                        <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" required>
                            @php
                                $currencyposition2 = ['Before', 'After'];
                            @endphp
                            @foreach ($currencyposition2 as $currencyposition1)
                                <option value="{{ $currencyposition1 }}" {{ $company->currency_position === $currencyposition1 ? 'selected' : '' }}>
                                    {{ __('general.' . $currencyposition1) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="statusCompany">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required>
                            @php
                                $status1 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $company->status === $status ? 'selected' : '' }}>
                                    {{ __('general.' .$status) }}
                                </option>
                            @endforeach            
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
                        <textarea type="textarea" name="note" id="companyNote" class="form-control" aria-label="companyNote" required rows="7">{{ $company->note }}</textarea>
                    </div>

                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                        <textarea type="textarea" name="term" id="companyTerm" class="form-control" aria-label="companyTerm" required rows="7">{{ $company->term }}</textarea>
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