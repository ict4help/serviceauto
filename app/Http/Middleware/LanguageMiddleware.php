<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageMiddleware
{
    public function handle($request, Closure $next)
    {
        $locale = Session::get('language') ?? 'en';
        // Session::put('language', $locale); // We don't need to call Session::put() again in the middleware unless you're defaulting it.
        App::setLocale($locale);

        return $next($request);
    }
}

