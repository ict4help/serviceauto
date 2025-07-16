<div id="site-logo" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Site_Logo') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label" for="logoSite">{{ __('Logo') }}</label>
                    <input type="text" class="form-control" name="logoSite" value="{{ __('general.Site_Logo_Info') }}" disabled>
                </div>                            
            </form>
        </div>
    </div>
</div>