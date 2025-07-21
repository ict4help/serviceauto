<div class="row mt-4">
    <div class="row justify-content-center mt-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header text-white" style="background: #3F4E5E;">
                    {{ __('general.Login1') }}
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
                    <div class="row">
                            <button type="submit" class="col-sm-6 col-md-6 btn btn-md">
                                {{ __('general.Login') }}
                            </button>

                            @if (Route::has('password.request'))
                                <a class="col-sm-6 col-md-6 btn btn-md" href="{{ route('password.request') }}">
                                    {{ __('general.Forgot_Your_Password?') }}
                                </a>
                            @endif
                        </div>
                    </div>                
                </div>
                </form>
            </div>
        </div>
    </div>
</div>