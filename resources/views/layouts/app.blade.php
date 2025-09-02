<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    @php
        use Illuminate\Support\Facades\Schema;
        use Illuminate\Support\Facades\DB;

        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            if (Schema::hasTable('settings')) {
                $sitename = DB::table('settings')->orderBy('id', 'desc')->value('sitename');
                $showlinks = DB::table('settings')->orderBy('id', 'desc')->value('show_link');
                $classcontainer = DB::table('settings')->orderBy('id', 'desc')->value('classcontainer');
                $registerstatus = DB::table('settings')->orderBy('id', 'desc')->value('registerstatus');
            }
        }else{
            $sitename = null;
            $showlinks = null;
            $classcontainer = null;
            $registerstatus = null;
        }
    @endphp

    <title>{{ $sitename ?? config('app.name', '') }}</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <meta name="description" content="Login to your ServiceAuto account to manage your services and bookings.">
    <meta name="keywords" content="ServiceAuto, login, car services, auto repair">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Scripts -->
    @include('partials.stylesheets')

</head>
<body>
    <div class="{{ $classcontainer ?? 'container-fluid' }}">
        <div class="row sticky-top">
            <div class="p-2" style="position: absolute; width: 100px;">
                <a href="{{ url('/') }}" class="btn btn-sm fs-5 text-white"><x-application-logo/></a>
            </div>
            <div class="rounded-2" style="background: #3F4E5E;">
                @include('layouts.navigation')
            </div>
        </div>

        <!-- <main class="py-4"> -->
        <main>
            <div class="row mb-4">
                <div class="mt-3">
                    <div style="margin-left: 90px;">
                        @include('partials.messages')
                    </div>
                    @yield('content')
                </div>
            </div>
            <div class="container">
                <div class="footer"><hr>
                    <a class="float-end" href="{{ url('/') }}">© {{date('Y')}} {{ $sitename }}. {{ __('general.AllRightReserved') }}</a>
                </div>
            </div>
        </main>
    </div>
    @include('partials.javascripts')
</body>
</html>
