@extends('layouts.app')

@section('content')
<div class="container">
<div class="row mt-4">
    <div class="row justify-content-center mt-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header text-white" style="background: #3F4E5E;">
                    {{ __('general.Reset_Password') }}
                </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif                    

                    <div class="row mb-3">
                        <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('general.Email_Address') }}</label>

                        <div class="col-md-8">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col text-center">
                            <button type="submit" class="btn btn btn-md">
                                {{ __('general.Send_Password_Reset_Link') }}
                            </button>
                        </div>
                    </div>                    
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection