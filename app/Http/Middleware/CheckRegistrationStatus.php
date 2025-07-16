<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class CheckRegistrationStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $registerstatus = Setting::orderBy('id', 'desc')->value('registerstatus');

        // if (strtolower($registerstatus) === 'NO') {  // comparing lowercase to uppercase 'NO'
        // if (strtolower($registerstatus) === 'no') {  // both sides lowercase
        if ($registerstatus == 'NO') {  // only upercase
            abort(403, 'Registration is currently disabled.');
        }

        return $next($request);
    }
}
