<div id="site-calendar" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Calendar') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="settingCalendar" class="form-label">{{ __('general.Show_Calendar_Grid') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Show_Calendar_Grid_Info') }}"></i></span>
                    <div class="input-group">
                    <select class="form-select" name="calendartimegrid" id="settingCalendar" aria-label="settingCalendar" required>
                        <option value="" selected>{{ __('general.Select') }}</option>
                        @php
                            $calendartimegrid2 = ['dayGridMonth', 'timeGridWeek', 'timeGridDay'];
                        @endphp
                        @foreach ($calendartimegrid2 as $calendartimegrid1)
                            <option value="{{ $calendartimegrid1 }}" {{ $setting->calendartimegrid === $calendartimegrid1 ? 'selected' : '' }}>
                                {{ __('general.' .$calendartimegrid1) }}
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