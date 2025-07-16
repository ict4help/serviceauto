@if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
	@include('appointment.calendar_admin')
@else
	@include('appointment.calendar_user')
@endif
