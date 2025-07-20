@extends('layouts.app')

@section('content')

<title>{{ __('general.Mechanic') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Mechanic')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('mechanic.store') }}">
        @csrf

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="mechanicName">{{ __('general.Name') }}</label>
                <input type="text" maxlength="45" name="name" id="mechanicName" class="form-control" aria-label="mechanicName" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="userID">{{ __('general.User') }}</label>
                <select class="form-select" name="user_id" id="userID" aria-label="userID" required>
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->username }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="statusMechanic">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusMechanic" aria-label="statusMechanic" disabled>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <a href="{{ route('mechanic.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>

@endsection