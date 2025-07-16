<div id="site-links" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Links') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="input-group mb-1" for="showLink">{{ __('general.Show_Links') }}</label>
                    <div class="input-group">
                        <select class="form-select" name="show_link" id="showLink" aria-label="showLink" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $showlink2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($showlink2 as $showlink1)
                                <option value="{{ $showlink1 }}" {{ $setting->show_link === $showlink1 ? 'selected' : '' }}>
                                    {{ __('general.' .$showlink1) }}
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