@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row mt-4">
        <div class="row justify-content-center mt-4">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #3F4E5E;">
                        {{ __('general.Login') }}
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label">{{ __('general.Email_Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="password" class="form-label">{{ __('general.Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('general.Remember_Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-inline">
                            <button type="submit" class="btn btn-md">{{ __('general.Login') }}</button>
                            @if (Route::has('password.request'))
                                <a class="btn btn-md float-end text-secondary" href="{{ route('password.request') }}">{{ __('general.Forgot_Your_Password?') }}</a>
                            @endif
                        </div>                
                    </div>

                    </form>
                    @php
                    use App\Models\Setting;
                        $registerstatus = Setting::orderBy('id', 'desc')->value('registerstatus');
                    @endphp
                    @if($registerstatus == 'NO')
                        <hr>
                        <div class="text-center text-sm text-gray-600 dark:text-gray-400 mb-3">{{ __('general.Readme') }}<i class="bi bi-exclamation-circle ms-2 text-sm text-gray-600 dark:text-gray-400" data-bs-toggle="popover" data-bs-placement="top" data-bs-html="true" data-bs-title="{{ __('Register') }}" data-bs-content="{{ __('general.Register_Status_Info') }}"></i></div>
                    @else                    
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection