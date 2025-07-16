@if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
	@include('appointment.edit_admin_modal')
@else
	@include('appointment.edit_user_modal')
@endif
