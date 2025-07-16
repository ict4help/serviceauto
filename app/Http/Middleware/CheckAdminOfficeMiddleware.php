<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAdminOfficeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Allow access to /home or other public routes
        if ($request->is('home')) {
            return $next($request);
        }

        // Adjust logic depending on how your roles work
        if (!$user || (!$user->isAdmin() && !$user->isOffice())) {
            return redirect('/home')->with('error', __('general.Forbiden_access'));
        }

        return $next($request);
    }
}
