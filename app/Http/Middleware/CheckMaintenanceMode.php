<?php

namespace App\Http\Middleware;

use App\Models\Settings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $settings = Settings::query()
            ->first(['maintenance_mode', 'maintenance_message']);

        // Maintenance Mode চালু না থাকলে স্বাভাবিকভাবে চলবে
        if (!$settings || !$settings->maintenance_mode) {
            return $next($request);
        }

        // Login এবং Password Reset routes চালু থাকবে
        if ($request->routeIs('login', 'password.*')) {
            return $next($request);
        }

        // Authenticated Superadmin এবং Dashboard permission থাকা user access পাবে
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (
            $user &&
            (
                $user->hasRole('superadmin') ||
                Gate::allows('dashboard.view')
            )
        ) {
            return $next($request);
        }

        // সাধারণ visitor-দের Maintenance Page দেখাবে
        return response()->view('errors.503', [
            'maintenanceMessage' => $settings->maintenance_message
                ?: 'Our website is currently undergoing scheduled maintenance. Please check back shortly.',
        ], 503);
    }
}
