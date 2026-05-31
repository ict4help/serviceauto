<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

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
        $timezone = null;

        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            try {
                if (Schema::hasTable('settings')) {
                    $timezone = DB::table('settings')->orderBy('id', 'desc')->value('timezone');
                }
            } catch (\Exception $e) {
                // Optional: log the error or handle silently
                $timezone = null;
            }
        }
    }
}
