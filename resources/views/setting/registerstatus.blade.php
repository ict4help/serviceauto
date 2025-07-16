<div id="site-register" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Register') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteLicense" class="form-label">{{ __('general.Register') }} - {{ __('general.Status') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Registration_Information') }}"></i></span>
                    <div class="input-group mb-4">
                        <select class="form-select" name="registerstatus" id="registerStatus" aria-label="registerStatus" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $registerstatus2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($registerstatus2 as $registerstatus1)
                                <option value="{{ $registerstatus1 }}" {{ $setting->registerstatus === $registerstatus1 ? 'selected' : '' }}>
                                    {{ __('general.' .$registerstatus1) }}
                                </option>
                            @endforeach            
                        </select>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>                            
            </form>
        </div>
    </div>
</div>