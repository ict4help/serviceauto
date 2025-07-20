<!-- <div id="site-name" class="settings-panel d-none"> -->
<div id="site-name" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Site_Name') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteName" class="form-label">{{ __('general.Site_Name') }}</label>
                        <div class="input-group">
                        <input type="text" name="sitename" value="{{ $setting->sitename }}" id="siteName" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>                            
            </form>
        </div>
    </div>
</div>