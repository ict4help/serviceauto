@extends('layouts.app')

@section('content')

<title>{{ __('general.Description') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Description')}}</b>
    </div><hr>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <div class="container p-4">
        <div class="row gx-5">
            Add your description here!
        </div>
    </div>

</div>
@stop