@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-people-fill"></i> {{ __('general.Profile')}} | {{ __('general.Edit') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('profile.update', $profile->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
                <input type="text" minlength="6" maxlength="45" name="name" name="name" value="{{$profile->name}}" id="userName" class="form-control" aria-label="userName" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('general.Only_Letters_Allowed') }}" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="userUserName">{{ __('general.UserName') }}</label>
                <input type="text" minlength="6" maxlength="10" name="username" value="{{$profile->username}}" id="userUserName" class="form-control" aria-label="userUserName" pattern="^[a-z]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z]/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="userEmail">{{ __('general.Email') }}</label>
                <input type="text" minlength="6" maxlength="45" name="email" value="{{$profile->email}}" id="userEmail" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userPassword">{{ __('general.Password') }}</label>
                <input type="password" minlength="6" maxlength="20" pattern="^\S+$" name="password" id="userPassword" class="form-control @error('password') is-invalid @enderror" aria-label="userPassword" autocomplete="new-password" placeholder="{{ __('general.Leave_Blank') }}">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="passwordConfirm">{{ __('general.Confirm_Password') }}</label>
                <input type="password" name="password_confirm" minlength="6" maxlength="20" pattern="^\S+$" id="passwordConfirm" class="form-control" autocomplete="new-password" placeholder="{{ __('general.Leave_Blank') }}">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('general.Role') }}</label>
                <input type="text" name="role_id" value="{{$profile->role_id}}" class="form-control" aria-label="roleId" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="userStatus" aria-label="userStatus" disabled>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $profile->status === $status1 ? 'selected' : '' }}>{{ __($status1) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('home') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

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
  ['userUserName', 'userEmail', 'userPassword', 'passwordConfirm'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection