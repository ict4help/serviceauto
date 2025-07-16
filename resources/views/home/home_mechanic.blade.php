@extends('layouts.app')

@section('content')
<?php  
    use App\Models\Setting;
    $sitename = Setting::orderBy('id', 'desc')->value('sitename');
?>
<?php  
    $tokenMechanic = encrypt('role_id|' . \App\Models\User::ROLE_MECHANIC);
?>
<div class="container">

    <h2 style="margin-left: 90px;"><i class="bi bi-house-door-fill"></i> {{ $sitename }} | {{ __('general.Home') }}</h2><hr>

    <div class="row justify-content-center">
        <div class="col-md-12 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white">
                        <div>{{ __('general.Hours_This_Month') }} <span class="float-end">{{ $hoursmechanic }}</span></div>
                    </div>
                    <div class="card-body">                        
                        <!-- <p class="text-center"><i class="bi bi-people-fill" style="font-size: 120px;"></i></p> -->
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{route('appointment.calendar')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">
                        
                    </div>
                    <div class="card-body" style="font-size: 20px;">
                        <b class="" style="font-size: 20px;">{{ __('general.Appointments') }} - {{ __('general.Today') }} <span class="float-end">{{ $appointments }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-calendar3" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{route('service.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">
                        
                    </div>
                    <div class="card-body" style="font-size: 20px;">
                        <b class="" style="font-size: 20px;">{{ __('general.Services') }}<span class="float-end">{{ $services }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-tools" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
    </div>

@endsection