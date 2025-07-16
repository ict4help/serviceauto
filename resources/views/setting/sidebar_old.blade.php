<div class="row">
    <!-- Sidebar -->
    <div class="col-md-2">
        <ul class="list-group list-group-flush shadow-sm rounded border-bottom mb-4" id="settingsMenu">
            <li class="list-group-item" data-target="timezone">{{ __('general.Timezone') }}</li>
            <li class="list-group-item" data-target="site-name">{{ __('general.Site_Name') }}</li>
            <li class="list-group-item" data-target="site-logo">{{ __('general.Site_Logo') }}</li>
            <li class="list-group-item" data-target="site-favicon">{{ __('general.Site_Favicon') }}</li>
            <li class="list-group-item" data-target="invoice-setting">{{ __('general.Invoice') }} {{ __('general.Setting') }}</li>
            <li class="list-group-item" data-target="site-links">{{ __('general.Links') }}</li>
            <li class="list-group-item" data-target="site-license">{{ __('general.License') }}</li>
            <li class="list-group-item" data-target="site-calendar">{{ __('general.Calendar') }}</li>
            <li class="list-group-item" data-target="site-cronjob">{{ __('general.CronJob') }}</li>
            <li class="list-group-item" data-target="site-template">{{ __('general.Template') }}</li>
        </ul>
    </div>

    <!-- Form Panel -->
    <div class="col-md-10">
        @include('setting.timezone')
        @include('setting.name')
        @include('setting.logo')
        @include('setting.favicon')
        @include('setting.invoice')            
        @include('setting.links')
        @include('setting.license')
        @include('setting.calendar')
        @include('setting.cronjob')
        @include('setting.template')
    </div>
</div>