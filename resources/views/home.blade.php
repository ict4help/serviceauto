@if(Auth::user()->isAdmin() OR Auth::user()->isOffice())
	@include('home.home_admin')
@elseif(Auth::user()->isMechanic())
	@include('home.home_mechanic')
@elseif(Auth::user()->isClient())
	@include('home.home_client')
@elseif(Auth::user()->isVendor())
	@include('home.home_vendor')
@elseif(Auth::user()->isBasic())
	@include('home.home_user')
@else
@endif