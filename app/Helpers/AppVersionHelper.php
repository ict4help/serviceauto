<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

class AppVersionHelper
{

	public static function getAppVersion(): string
    {
        return DB::table('settings')->value('appversion') ?? '1.0.0';
    }

    public static function getRemoteVersion(): ?string
    {
        $licenseServerPath = Setting::orderBy('id', 'desc')->value('licenseserverpath');

        $licenseServerPath = rtrim($licenseServerPath, '/'); // Avoid SLASH after path
        $apiUrl = $licenseServerPath . '/api/verify-appversion';

        try {
            $response = Http::timeout(5)->get($apiUrl);
            if ($response->successful()) {
                return $response->json('app_version');
            }
        } catch (\Exception $e) {
            // log error if needed
        }
        return null;
    }

    public static function remoteUpdateFileExists(): bool
    {
        $version = self::getRemoteVersion();
        if (!$version) {
            return false;
        }

        // $url = "https://your-server.com/releases/update_v{$version}.zip";
        $url = "$licenseServerPath . '/releases/update_v{$version}.zip'";

        try {
            $response = Http::timeout(5)->head($url);
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

}