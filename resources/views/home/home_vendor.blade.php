@extends('layouts.app')

@section('content')

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
    <div class="text-center text-success fs-5" style="margin-left: 90px;">
        {{ __('general.Home_Welcome_Logged_User')}}
    </div><hr>
    <div class="text-center fs-6" style="margin-left: 90px;">
        {{ __('general.Home_Logged_User')}}
    </div>
</div>

@endsection