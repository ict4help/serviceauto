@if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
    @include('appointment.create_admin_modal')
@else
@endif
