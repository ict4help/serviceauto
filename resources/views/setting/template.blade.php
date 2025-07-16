<div id="site-template" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Template') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteLicense" class="form-label">{{ __('general.Template_Page_Width') }}</label>
                    <div class="input-group mb-4">
                        <select class="form-select" name="classcontainer" id="classContainer" aria-label="classContainer" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $classcontainer2 = ['container', 'container-fluid'];
                            @endphp
                            @foreach ($classcontainer2 as $classcontainer1)
                                <option value="{{ $classcontainer1 }}" {{ $setting->classcontainer === $classcontainer1 ? 'selected' : '' }}>
                                    {{ __('general.' .$classcontainer1) }}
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