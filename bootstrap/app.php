<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
        $middleware->web(append:[
            \App\Http\Middleware\LanguageMiddleware::class,
            // \App\Http\Middleware\CheckAdminOfficeMiddleware::class,
            \App\Http\Middleware\InstallLockMiddleware::class,
            \App\Http\Middleware\CheckInstallationMiddleware::class,
        ]);
        $middleware->alias([
            'check.admin.office' => \App\Http\Middleware\CheckAdminOfficeMiddleware::class,
            'install.lock' => \App\Http\Middleware\InstallLockMiddleware::class,
            'check.registration' => \App\Http\Middleware\CheckRegistrationStatus::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
