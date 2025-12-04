@extends('layouts.app')

@section('content')

<title>{{ __('general.Documentation') }}</title>

<div class="shadow p-2 text-start px-4">

	<div class="text-left fs-4" style="margin-left: 90px;">
		<b><i class="bi bi-person-lines-fill"></i> {{ __('general.Documentation')}}</b>
	</div><hr>

	<div class="container p-4">
		<div class="row gx-5">
			Add your documentation here!
		</div>
	</div>

</div>
@stop