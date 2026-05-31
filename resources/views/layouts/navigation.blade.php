<nav class="navbar navbar-expand-md">
    <div class="container-fluid" style="margin-left: 90px;">
        <a class="nav-link text-white" href="{{ url('/') }}">
            {{ $sitename ?? config('app.name', '') }}
        </a>
        @include('components.language-switch')        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <!-- <span class="navbar-toggler-icon"></span> --><span class="text-white fs-6">Menu</span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                @auth                        
                    @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                    <div class="nav-link">
                        <a href="{{route('appointment.calendar')}}" class="text-white-50">{{ __('general.Appointments') }}</a>
                    </div>           
                    <div class="nav-link">
                        <a href="{{route('service.index')}}" class="text-white-50">{{ __('general.Services') }}</a>
                    </div>
                    <div class="nav-link">
                        <a href="{{route('invoice.index')}}" class="text-white-50">{{ __('general.Invoices') }}</a>
                    </div>
                    <div class="nav-link">
                        <a href="{{route('setting.index')}}" class="text-white-50">{{ __('general.Settings') }}</a>
                    </div>
                    @elseif(Auth::user()->isMechanic())
                    <div class="nav-link">
                        <a href="{{route('appointment.calendar')}}" class="text-white-50">{{ __('general.Appointments') }}</a>
                    </div>
                    <div class="nav-link">
                        <a href="{{route('service.index')}}" class="text-white-50">{{ __('general.Services') }}</a>
                    </div>
                    @elseif(Auth::user()->isClient())
                    <div class="nav-link">
                        <a href="{{route('appointment.calendar')}}" class="text-white-50">{{ __('general.Appointments') }}</a>
                    </div>
                    <div class="nav-link">
                        <a href="{{route('service.index')}}" class="text-white-50">{{ __('general.Services') }}</a>
                    </div>
                    <div class="nav-link">
                        <a href="{{route('vehicle.index')}}" class="text-white-50">{{ __('general.Vehicles') }}</a>
                    </div> 
                    @endif

                    
                @endauth              
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                        @if($countAppointmentsActive)
                            <a href="{{ route('appointment.calendar') }}" class="" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{ __('general.Active_Appointment_Info') }}"><i class="bi bi-info-circle text-warning"></i></a>
                        @else
                        @endif

                        @if($countServicesActive)
                            <a href="{{ route('service.index') }}" class="ms-3" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{ __('general.Active_Service_Info') }}"><i class="bi bi-info-circle text-warning"></i></a>
                        @else
                        @endif

                        @if($countInvoicesUnpaid)
                            <a href="{{ route('invoice.index') }}" class="ms-3" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{ __('general.Unpaid_Invoice_Info') }}"><i class="bi bi-info-circle text-warning"></i></a>
                        @else
                        @endif
                    @else
                    @endif
                @endauth
            </ul>
            

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">                
                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="{{ route('login') }}">{{ __('general.Login') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register') AND $registerstatus == 'YES')
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="{{ route('register') }}">{{ __('general.Register') }}</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle text-white-50" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{route('profile.edit')}}">{{ __('general.Profile') }}</a><hr>
                            @auth
                            @if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
                            <a class="dropdown-item" href="{{route('setting.index')}}">{{ __('general.Settings') }}</a><hr>
                            @endif
                            @endauth
                            @if($showlinks == 'YES')
                            <a class="dropdown-item" href="{{url('/description')}}">{{ __('general.Description') }}</a>
                            <a class="dropdown-item" href="{{url('/documentation')}}">{{ __('general.Documentation') }}</a><hr>
                            @else
                            @endif
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                {{ __('general.Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>