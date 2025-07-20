@extends('layouts.app')

@section('content')

<title>{{ __('general.Mechanic') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Mechanic')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('mechanic.update', $mechanic->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="form-label mb-1" for="mechanicName">{{ __('general.Name') }}</label>
                <input type="text" maxlength="45" name="name" value="{{$mechanic->name}}" id="mechanicName" class="form-control" aria-label="mechanicName" required placeholder="max. 45 char.">
            </div>

            <div class="col-sm-4 mb-4">
                <label class="form-label mb-1" for="userID">{{ __('general.User') }}</label>
                <select class="form-select" name="user_id" id="userID" aria-label="userID" required>
                    <option value="" disabled {{ !$mechanic->user_id ? 'selected' : '' }}>{{ __('Select...') }}</option>
                    @foreach($users as $user) <option value="{{ $user->id }}" {{ $mechanic->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }} - {{ $user->username }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="form-label mb-1" for="statusMechanic">{{ __('general.Status') }}&nbsp;</label><i class="bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Mechanic_Status') }}"></i>
                <select class="form-select" name="status" id="statusMechanic" aria-label="statusMechanic" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $mechanic->status === $status ? 'selected' : '' }}>
                            {{ __($status) }}
                        </option>
                    @endforeach            
                </select>
            </div>
        </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ route('mechanic.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>

@endsection