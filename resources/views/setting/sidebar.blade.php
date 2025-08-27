<div class="accordion" id="accordionExample">
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTimezone" aria-expanded="true" aria-controls="collapseTimezone">{{ __('general.Timezone') }}</button>
		</h2>
		<div id="collapseTimezone" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.timezone')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSiteName" aria-expanded="false" aria-controls="collapseSiteName">{{ __('general.Site_Name') }}</button>
		</h2>
		<div id="collapseSiteName" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.sitename')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSitePath" aria-expanded="false" aria-controls="collapseSitePath">{{ __('general.Site_Path') }}</button>
		</h2>
		<div id="collapseSitePath" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.sitepath')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSiteLogo" aria-expanded="false" aria-controls="collapseSiteLogo">{{ __('general.Site_Logo') }}</button>
		</h2>
		<div id="collapseSiteLogo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.logo')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFavicon" aria-expanded="false" aria-controls="collapseFavicon">{{ __('general.Site_Favicon') }}</button>
		</h2>
		<div id="collapseFavicon" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.favicon')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInvoice" aria-expanded="false" aria-controls="collapseInvoice">{{ __('general.Invoice') }} {{ __('general.Setting') }}</button>
		</h2>
		<div id="collapseInvoice" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.invoice')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLinks" aria-expanded="false" aria-controls="collapseLinks">{{ __('general.Links') }}</button>
		</h2>
		<div id="collapseLinks" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.links')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLicense" aria-expanded="false" aria-controls="collapseLicense">{{ __('general.License') }}</button>
		</h2>
		<div id="collapseLicense" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.license')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCalendar" aria-expanded="false" aria-controls="collapseCalendar">{{ __('general.Calendar') }}</button>
		</h2>
		<div id="collapseCalendar" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.calendar')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCronJob" aria-expanded="false" aria-controls="collapseCronJob">{{ __('general.CronJob') }}</button>
		</h2>
		<div id="collapseCronJob" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.cronjob')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTemplate" aria-expanded="false" aria-controls="collapseTemplate">{{ __('general.Template') }}</button>
		</h2>
		<div id="collapseTemplate" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.template')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegister" aria-expanded="false" aria-controls="collapseRegister">{{ __('general.Register') }}</button>
		</h2>
		<div id="collapseRegister" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.registerstatus')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUpdates" aria-expanded="false" aria-controls="collapseUpdates">{{ __('general.Updates') }}</button>
		</h2>
		<div id="collapseUpdates" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.updates')
			</div>
		</div>
	</div>
	<div class="accordion-item">
		<h2 class="accordion-header">
		<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLogs" aria-expanded="false" aria-controls="collapseLogs">{{ __('general.Logs') }}</button>
		</h2>
		<div id="collapseLogs" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				@include('setting.logs')
			</div>
		</div>
	</div>
</div>