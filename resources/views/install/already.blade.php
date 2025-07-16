@extends('layouts.app')

@section('content')

<h2>{{ __('general.INSTALLATION_ALREADY_COMPLETE') }}</h2>
<p>{{ __('general.INSTALLATION_ALREADY_COMPLETE_TEXT') }}</p>
<a href="{{ url('/') }}">{{ __('general.Go_to_home') }}</a>

@stop