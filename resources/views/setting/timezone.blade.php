<div id="timezone" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Timezone') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="timeZone" class="form-label">{{ __('general.Select') }}</label>                                
                    <div class="input-group">
                        <select class="form-select" name="timezone" id="vendorID" aria-label="vendorID" required>
                            <option value="" disabled {{ !$setting->timezone ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                            @foreach($timezones as $timezone1) <option value="{{ $timezone1->zone }}" {{ $setting->timezone == $timezone1->zone ? 'selected' : '' }}>{{ $timezone1->zone }}</option>@endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>