@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-people-fill"></i> {{ __('general.User')}} | {{ __('general.Edit') }}</b>
                <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $user->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xlg-12 mb-2"><div class="text-center">{{ __('general.User') }} {{ __('general.Details') }}</div><hr>
            <div class="border p-2">
                <div class="row">
                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
                        <input type="text" name="name" value="{{$user->name}}" minlength="6" maxlength="45" id="userName" class="form-control" aria-label="userName" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('general.Only_Letters_Allowed') }}" required>
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="input-group mb-1" for="userUserName">{{ __('general.UserName') }}</label>
                        <input type="text" name="username" minlength="6" maxlength="10" value="{{$user->username}}" id="userUserName" class="form-control" aria-label="userUserName" pattern="^[a-z]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z]/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="userRole">{{ __('general.Role') }}</label>
                        <select class="form-select" name="role_id" id="userRole" aria-label="userRole" required>
                            @php
                                $role2 = ['Admin', 'Office', 'Mechanic', 'Client', 'Vendor', 'User'];
                            @endphp
                            @foreach ($role2 as $role1)
                                <option value="{{ $role1 }}" {{ $user->role_id === $role1 ? 'selected' : '' }}>{{ __('general.' . $role1) }}</option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="userEmail">{{ __('general.Email') }}</label>
                        <input type="text" name="email" minlength="6" maxlength="45" value="{{$user->email}}" id="userEmail" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="input-group mb-1" for="userPassword">{{ __('general.Password') }}</label>
                        <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" title="{{ __('general.No_Space') }}" id="userPassword" class="form-control" aria-label="userPassword" autocomplete="new-password" placeholder="{{ __('general.Leave_Blank') }}">
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="userStatus" aria-label="userStatus" required>
                            @php
                                $status2 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status2 as $status1)
                                <option value="{{ $status1 }}" {{ $user->status === $status1 ? 'selected' : '' }}>{{ __('general.' . $status1) }}</option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-12 col-xlg-12"><div class="text-center">{{ __('general.Invoice') }} {{ __('general.Details') }}</div><hr>
            <div class="border p-2 mb-2 bg-secondary bg-opacity-10">
                <div class="row">
                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" maxlength="19" value="{{ $user->phonenumber }}" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="max. 19 char.">
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="clientCountry">{{ __('general.Country') }}</label>
                        <input type="text" maxlength="45" value="{{ $user->country }}" name="country" id="clientCountry" class="form-control" aria-label="clientCountry" placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" maxlength="45" value="{{ $user->county }}" name="county" id="countyName" class="form-control" aria-label="countyName" placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" maxlength="45" value="{{ $user->city }}" name="city" id="cityName" class="form-control" aria-label="cityName" placeholder="max. 45 char.">
                    </div>

                    <div class="col-sm-3 mb-4">
                        <label class="form-label mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" maxlength="15" value="{{ $user->zip }}" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="max. 15 char.">
                    </div>

                    <div class="col-sm-9 mb-4">
                        <label class="form-label mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" name="address" value="{{ $user->address }}" id="addressName" class="form-control" aria-label="addressName" required>
                    </div>
                    
                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" name="website" value="{{ $user->website }}" id="webSite" class="form-control" aria-label="webSite" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $user->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="cuiNr">{{ __('general.CUI_CIF') }}</label>
                        <input type="text" name="cuinr" value="{{ $user->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="norcNr">{{ __('general.NORC_Number') }}</label>
                        <input type="text" name="norcnr" value="{{ $user->norcnr }}" id="norcNr" class="form-control" aria-label="norcNr" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" name="bank_name" value="{{ $user->bank_name }}" id="bankName" class="form-control" aria-label="bankName" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="form-label mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $user->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" required>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>

@endsection

@section('javascripts')
<!-- Prevent typing space under input field -->
<!-- This is for one element -->
<!-- <script>
  document.getElementById('userPassword').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  ['userUserName', 'userEmail', 'userPassword'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection