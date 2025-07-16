<!-- <div id="site-path" class="settings-panel d-none"> -->
<div id="site-path" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Site_Path') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="sitePath" class="form-label">{{ __('general.Site_Path') }}</label>
                        <div class="input-group">
                        <input type="text" name="sitepath" value="{{ $setting->sitepath }}" id="sitePath" class="form-control" placeholder="http://your_site.com" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>                            
            </form>
        </div>
    </div>
</div>