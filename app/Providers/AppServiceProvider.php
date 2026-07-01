<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Blade;
use App\Models\Setting;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Invoice;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Only try if the settings table exists (prevents error during migrations)
        $appSetting = null;
        $timezone = null;
        $countAppointmentsActive = 0;
        $countServicesActive = 0;
        $countInvoicesUnpaid = 0;

        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            try {
                if (Schema::hasTable('settings')) {

                    $appSetting = Setting::first();
                    $timezone = $appSetting?->timezone;                    
                    $countAppointmentsActive = Appointment::where('status', 'Inactive')->count();
                    $countServicesActive = Service::where('status', 'Active')->count();
                    $countInvoicesUnpaid = Invoice::where('status', 'Unpaid')->count();
                }
            } catch (\Throwable $e) {
                // optionally log:
                // report($e);
            }
        }

        View::share(compact('appSetting','timezone','countAppointmentsActive','countServicesActive','countInvoicesUnpaid'));
    }
}
