<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!File::exists(storage_path('installed.lock'))) {
            // Allow access to these routes before installation
            if (str_starts_with($request->path(), 'install') || str_starts_with($request->path(), 'applogo') || str_starts_with($request->path(), 'appicon')) {
                
                return $next($request); // ✅ Allow these without redirect
            }

            return redirect('/install'); // 🚫 Block everything else
        }

        return $next($request); // ✅ Default path when installed
    }
}