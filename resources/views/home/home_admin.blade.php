@extends('layouts.app')

@section('content')
<?php  
    use App\Models\Setting;
    $sitename = Setting::orderBy('id', 'desc')->value('sitename');
?>
<?php  
    $tokenAdmin = encrypt('role_id|' . \App\Models\User::ROLE_ADMIN);
    $tokenOffice = encrypt('role_id|' . \App\Models\User::ROLE_OFFICE);
    $tokenMechanic = encrypt('role_id|' . \App\Models\User::ROLE_MECHANIC);
    $tokenClient = encrypt('role_id|' . \App\Models\User::ROLE_CLIENT);
    $tokenVendor = encrypt('role_id|' . \App\Models\User::ROLE_VENDOR);
    $tokenBasic = encrypt('role_id|' . \App\Models\User::ROLE_BASIC);
?>
<div class="container">

    <h2 style="margin-left: 90px;"><i class="bi bi-house-door-fill"></i> {{ $sitename }} | {{ __('general.Home') }}</h2><hr>

    <div class="row justify-content-center">
        @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
        <div class="col-md-3 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white">
                        <div><a href="{{ route('invoice.expense') }}" class="text-white">{{ __('general.Expenses_This_Month') }}</a><span class="float-end">{{ $expenses }}</span></div>
                    </div>
                    <div class="card-body">                        
                        <!-- <p class="text-center"><i class="bi bi-people-fill" style="font-size: 120px;"></i></p> -->
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <div><a href="{{ route('invoice.income') }}" class="text-black">{{ __('general.Incomes_This_Month') }}</a><span class="float-end">{{ $incomes }}</span></div>
                    </div>
                    <div class="card-body">                        
                        <!-- <p class="text-center"><i class="bi bi-people-fill" style="font-size: 120px;"></i></p> -->
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-black">
                        <div><a href="{{ route('service.labourhours') }}" class="text-black">{{ __('general.Hours_This_Month') }}</a><span class="float-end">{{ $hoursall }}</span></div>
                    </div>
                    <div class="card-body">                        
                        <!-- <p class="text-center"><i class="bi bi-people-fill" style="font-size: 120px;"></i></p> -->
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-6 mb-4">
            <!-- Section for Interactive Charts -->
            <!-- <div class="row justify-content-center mb-4"> -->
                <!-- <div class="col-sm-12 col-md-6"> -->
                    <div class="card shadow-lg rounded-3">
                        <div class="card-header bg-dark text-white">
                            <span>{{ __('general.Expenses_Last_Six_Months') }}</span>   
                            <button id="downloadExpensesPngChart" class="btn btn-xs btn-outline-light float-end">
                                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
                            </button>
                            <button id="downloadExpensesPdfChart" class="btn btn-xs btn-outline-light float-end">
                              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
                          </button>
                        </div>
                        <div class="card-body">
                            <canvas id="expensesChart" style="height: 400px;"></canvas>
                        </div>
                    </div>
                <!-- </div> -->
            <!-- </div> -->
        </div>

        <div class="col-sm-12 col-md-6 mb-4">
            <!-- Section for Interactive Charts -->
            <!-- <div class="row justify-content-center mb-4"> -->
                <!-- <div class="col-sm-12 col-md-6"> -->
                    <div class="card shadow-lg rounded-3">
                        <div class="card-header bg-dark text-white">
                            <span>{{ __('general.Incomes_Last_Six_Months') }}</span>   
                            <button id="downloadIncomesPngChart" class="btn btn-xs btn-outline-light float-end">
                                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
                            </button>
                            <button id="downloadIncomesPdfChart" class="btn btn-xs btn-outline-light float-end">
                              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
                          </button>
                        </div>
                        <div class="card-body">
                            <canvas id="incomesChart" style="height: 400px;"></canvas>
                        </div>
                    </div>
                <!-- </div> -->
            <!-- </div> -->
        </div>

        <div class="col-sm-12 col-md-6 mb-4">
            <!-- Section for Interactive Charts -->
            <!-- <div class="row justify-content-center mb-4"> -->
                <!-- <div class="col-sm-12 col-md-6"> -->
                    <div class="card shadow-lg rounded-3">
                        <div class="card-header bg-dark text-white">
                            <span>{{ __('general.Labour_Last_Six_Months') }}</span>
                            <button id="downloadLabourPngChart" class="btn btn-xs btn-outline-light float-end">
                                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
                            </button>
                            <button id="downloadLabourPdfChart" class="btn btn-xs btn-outline-light float-end">
                              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
                          </button>
                        </div>
                        <div class="card-body">
                            <canvas id="labourChart" style="height: 400px;"></canvas>
                        </div>
                    </div>
                <!-- </div> -->
            <!-- </div> -->
        </div>

        <div class="col-sm-12 col-md-6 mb-4">
            <!-- Section for Interactive Charts -->
            <!-- <div class="row justify-content-center mb-4"> -->
                <!-- <div class="col-sm-12 col-md-6"> -->
                    <div class="card shadow-lg rounded-3">
                        <div class="card-header bg-dark text-white">
                            {{ __('general.Services_Last_Six_Months') }}
                            <button id="downloadServicePngChart" class="btn btn-xs btn-outline-light float-end">
                                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
                            </button>
                            <button id="downloadServicePdfChart" class="btn btn-xs btn-outline-light float-end">
                              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
                          </button>
                        </div>
                        <div class="card-body">
                            <canvas id="serviceChart" style="height: 400px;"></canvas>
                        </div>
                    </div>
                <!-- </div> -->
            <!-- </div> -->
        </div>

        <div class="col-md-4 mb-4">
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
        <div class="col-md-4 mb-4">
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
        <div class="col-md-4 mb-4">
            <a href="{{route('invoice.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">
                        
                    </div>
                    <div class="card-body" style="font-size: 20px;">
                        <b class="" style="font-size: 20px;">{{ __('general.Invoices') }}<span class="float-end">{{ $invoices }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-file-spreadsheet-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="{{route('user.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Users') }} <span class="float-end">{{ $users }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-people-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="{{ route('users.filter', ['token' => urlencode($tokenClient)]) }}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Clients') }} <span class="float-end">{{ $clients }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-person-square" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="{{ route('users.filter', ['token' => urlencode($tokenMechanic)]) }}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Mechanics') }} <span class="float-end">{{ $mechanics }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-person-standing" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{ route('users.filter', ['token' => urlencode($tokenVendor)]) }}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Vendors') }} <span class="float-end">{{ $vendors }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-truck-front-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{route('vehicle.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Vehicles') }}<span class="float-end">{{ $vehicles }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-car-front-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{route('item.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.Items') }} <span class="float-end">{{ $items }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-box-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{route('itemlocation.index')}}">
                <div class="card shadow-lg" style="height: 17rem;">
                    <div class="card-header bg-info">

                    </div>
                    <div class="card-body">
                        <b class="" style="font-size: 20px;">{{ __('general.ItemsLocations') }} <span class="float-end">{{ $itemlocations }}</span></b><hr>
                        <p class="text-center"><i class="bi bi-geo-alt-fill" style="font-size: 120px;"></i></p>
                    </div>
                </div>
            </a>
        </div>
        @else
        @endif
    </div>
    
</div>
@endsection

@section('javascripts')
    @include('invoice.expenses_home_chart')
    @include('invoice.incomes_home_chart')
    @include('service.labour_home_chart')
    @include('service.service_home_chart')
@endsection