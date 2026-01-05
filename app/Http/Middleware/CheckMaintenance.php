<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckMaintenance
{
    public function handle(Request $request, Closure $next)
    {
        $maintenance = Setting::get('maintenance_mode', '0');

        if ($maintenance == '1') {
            // Allow SuperAdmins always
            if (Auth::check() && Auth::user()->isSuperAdmin()) {
                return $next($request);
            }

            // Allow Crisis Panel routes even during maintenance
            if ($request->is('crisis*') || $request->is('login') || $request->is('logout')) {
                return $next($request);
            }

            return response()->view('errors.maintenance', [], 503);
        }

        return $next($request);
    }
}
