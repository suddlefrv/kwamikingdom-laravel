<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->is('admin/*')
            || $request->is('admin')
            || $request->is('login')
            || $request->is('login/*')
            || $request->is('register')
            || $request->is('forgot-password')
            || $request->is('reset-password/*')
            || $request->is('auth/discord/*')
            || $request->is('robots.txt')
            || $request->is('sitemap.xml')
            || ($request->user() && $request->user()->permission > 0)
        ) {
            return $next($request);
        }

        $enabled = Cache::remember('site.maintenance.enabled', now()->addSeconds(30), function () {
            return (bool) DB::table('site_settings')
                ->where('key', 'maintenance_enabled')
                ->value('value');
        });

        if (!$enabled) {
            return $next($request);
        }

        if (!$request->user()) {
            return redirect()->guest(route('login'));
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'The site is temporarily unavailable for maintenance.',
                'maintenance' => true,
            ], 503);
        }

        return response()->view('maintenance', [
            'maintenanceMessage' => DB::table('site_settings')
                ->where('key', 'maintenance_message')
                ->value('value') ?: 'We are making a few improvements. Please check back soon.',
        ], 503);
    }
}
