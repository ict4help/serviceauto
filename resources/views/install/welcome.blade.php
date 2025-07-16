@extends('layouts.app')

@section('content')

<div class="text-center">
	<h3>{{ __('general.WELCOME_INSTALLATION') }}</h3>
	<a href="{{ route('install.step') }}">{{ __('general.START_INSTALLATION') }}</a>
</div>

@endsection