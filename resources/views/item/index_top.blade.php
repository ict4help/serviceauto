<div class="hstack gap-3 p-2">
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Active') }}" class="form-control">
	<input type="submit" class="btn btn-sm text-success fs-6" value="✅ {{ __('general.Active') }}"><span class="float-end">{{ $items_Active }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Inactive') }}" class="form-control">
	<input type="submit" class="btn btn-sm text-secondary fs-6" value="📊 {{ __('general.Inactive') }}"><span class="float-end">{{ $items_Inactive }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Warning') }}" class="form-control">
	<input type="submit" class="btn btn-sm text-warning fs-6" value="🟨 {{ __('general.Warning') }}"><span class="float-end">{{ $items_Warning }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('general.Alert') }}" class="form-control">
	<input type="submit" class="btn btn-sm text-danger fs-6" value="🟥 {{ __('general.Alert') }}"><span class="float-end">{{ $items_Alert }}</span>
	</form>
</div><hr>
