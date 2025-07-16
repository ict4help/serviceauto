<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class AppVersionHelper
{

	public static function getAppVersion(): string
    {
        return DB::table('settings')->value('appversion') ?? '1.0.0';
    }

}