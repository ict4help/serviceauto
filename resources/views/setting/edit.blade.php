@extends('layouts.app')

@section('content')
<?php  
    $tokenAdmin = encrypt('role_id|' . \App\Models\User::ROLE_ADMIN);
    $tokenOffice = encrypt('role_id|' . \App\Models\User::ROLE_OFFICE);
    $tokenMechanic = encrypt('role_id|' . \App\Models\User::ROLE_MECHANIC);
    $tokenClient = encrypt('role_id|' . \App\Models\User::ROLE_CLIENT);
    $tokenVendor = encrypt('role_id|' . \App\Models\User::ROLE_VENDOR);
    $tokenBasic = encrypt('role_id|' . \App\Models\User::ROLE_BASIC);
?>

<div class="shadow p-2 text-start px-4">

    <h2 style="margin-left: 90px;"><i class="bi bi-gear-fill"></i> {{ __('general.Settings') }}</h2><hr>

    <!-- <div class="hstack gap-2 p-2"> -->
    <div class="d-flex flex-wrap gap-2 p-2"> <!-- put them on 2'nd row on small screens -->
        <a href="{{route('company.index')}}">{{ __('general.Companies') }}</a><div class="vr"></div>
        <a href="{{ route('user.index') }}">{{ __('general.Users') }}</a><div class="vr"></div>
        <a href="{{ route('users.filter', ['token' => urlencode($tokenBasic)]) }}">{{ __('general.Basic') }}</a><div class="vr"></div>
        <a href="{{ route('users.filter', ['token' => urlencode($tokenClient)]) }}">{{ __('general.Clients') }}</a><div class="vr"></div>
        <a href="{{ route('users.filter', ['token' => urlencode($tokenMechanic)]) }}">{{ __('general.Mechanics') }}</a><div class="vr"></div>        
        <a href="{{ route('users.filter', ['token' => urlencode($tokenVendor)]) }}">{{ __('general.Vendors') }}</a><div class="vr"></div>
        <a href="{{route('vehicle.index')}}">{{ __('general.Vehicles') }}</a><div class="vr"></div>
        <a href="{{route('item.index')}}">{{ __('general.Items') }}</a><div class="vr"></div>
        <a href="{{route('itemlocation.index')}}">{{ __('general.ItemsLocations') }}</a><div class="vr"></div>
        <a href="{{route('tax.index')}}">{{ __('general.Taxes') }}</a><div class="vr"></div>
        <a href="{{route('unitmeasure.index')}}">{{ __('general.UnitsMeasure') }}</a><div class="vr"></div>
        <a href="{{route('invoice.index')}}">{{ __('general.Invoices') }}</a><div class="vr"></div>
        <a href="{{route('invoiceitem.index')}}">{{ __('general.InvoicesItems') }}</a><div class="vr"></div>
    </div>

    <div class="row mt-4">
        <div class="col-sm-4">
            @include('setting.commands')
        </div>

        <div class="col-sm-8 bg-secondary p-4 mb-4">
            @include('setting.sidebar')
        </div>
    </div>

</div>

<style>
    #settingsMenu .list-group-item.active {
        background-color: transparent !important;
        color: inherit !important;
        border-color: #dee2e6 !important; /* optional: keep border consistent */
        font-weight: bold;
    }
</style>

@endsection

@section('javascripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuItems = document.querySelectorAll('#settingsMenu li');
        const panels = document.querySelectorAll('.settings-panel');

        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                // Toggle active class
                menuItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');

                // Show the matching panel
                const target = item.getAttribute('data-target');
                panels.forEach(panel => {
                    panel.classList.add('d-none');
                });
                document.getElementById(target).classList.remove('d-none');
            });
        });
    });
</script>

<!-- Save only the changed data from sitebar -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form:not(.no-change-detection)').forEach(form => { //We use no-change-detection class because the Java detect when something change in Setting and when the language is changed give error "no change detected", so this avoid checking the language change
        const initialValues = {};

        form.querySelectorAll('input, select, textarea').forEach(el => {
            if (el.name) {
                initialValues[el.name] = el.value;
            }
        });

        form.addEventListener('submit', function (e) {
            let hasChanges = false;

            form.querySelectorAll('input, select, textarea').forEach(el => {
                const name = el.name;
                const value = el.value;

                if (name && initialValues.hasOwnProperty(name)) {
                    if (initialValues[name] !== value) {
                        hasChanges = true;
                    } else if (!['_token', '_method'].includes(name)) {
                        el.disabled = true;
                    }
                }
            });

            if (!hasChanges) {
                e.preventDefault();
                alert('No changes detected.');
                form.querySelectorAll('[disabled]').forEach(el => el.disabled = false);
            }
        });
    });
});

</script>

<!-- Check the License -->
<script>
    const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

    document.getElementById('check-license-btn').addEventListener('click', function () {
        fetch("{{ route('license.check') }}")
            .then(res => res.json().then(data => ({ status: res.status, body: data })))
            .then(({ status, body }) => {
                const el = document.getElementById('license-result');

                // Format date if available
                const formatDate = (dateStr) => {
                    try {
                        const date = new Date(dateStr);
                        return new Intl.DateTimeFormat(currentLocale, {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        }).format(date);
                    } catch (e) {
                        return dateStr;
                    }
                };

                if (status === 200 && body.status === 'Active') {
                    let message = `<span class="text-success">${body.message ?? '✅ {!! __('messages.license_active') !!}'}</span>`;

                    if (body.expired) {
                        message = `<span class="text-danger">{!! __('messages.license_expired') !!} ${formatDate(body.end_date)}</span>`;
                    } else if (body.expiring_soon) {
                        message += `<br><span class="text-warning">{!! __('messages.license_expire_soon') !!}: ${formatDate(body.end_date)}</span>`;
                    } else if (body.end_date) {
                        message += `<br>{!! __('messages.license_valid_until') !!}: ${formatDate(body.end_date)}`;
                    }

                    el.innerHTML = message;
                } else if (status === 404 && body.status === 'Inactive') {
                    el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_invalid') !!}'}</span>`;
                } else {
                    el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_server_error') !!}'}</span>`;
                }
            })
            .catch(() => {
                document.getElementById('license-result').innerHTML =
                    `<span class="text-danger">{!! __('messages.license_error') !!}</span>`;
            });
    });
</script>

<!-- <script>
    document.getElementById('check-license-btn').addEventListener('click', function () {
        fetch("{{ route('license.check') }}")
            .then(res => res.json().then(data => ({ status: res.status, body: data })))
            .then(({ status, body }) => {
                const el = document.getElementById('license-result');
                if (status === 200 && body.status === 'Active') {
                    // el.innerHTML = `<span class="text-success">✅ License is <strong>Active</strong> ${body.license_key ? `(${body.license_key})` : ''}</span>`;
                    el.innerHTML = `<span class="text-success">{!! __('messages.license_active') !!} ${body.license_key ? `(${body.license_key})` : ''}</span>`;
                } else if (status === 200 && body.status === 'Inactive') {
                    el.innerHTML = `<span class="text-danger">{!! __('messages.license_inactive') !!}</span>`;
                } else if (status === 404 && body.status === 'Inactive') {
                    el.innerHTML = `<span class="text-success">${body.message ?? 'Unknown error.'}</span>`;
                }  else {
                    // el.innerHTML = `<span class="text-danger">❌ License is <strong>${body.status}</strong>: ${body.message ?? 'Unknown error.'}</span>`;
                    el.innerHTML = `<span class="text-danger">${body.message ?? 'Unknown error.'}</span>`;
                }
            })
            .catch(() => {
                document.getElementById('license-result').innerHTML = `<span class="text-danger">⚠️ Error checking license. Try again.</span>`;
            });
    });
</script>

@endsection