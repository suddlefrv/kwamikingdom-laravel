<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function edit()
    {
        return view('admin.maintenance', [
            'enabled' => (bool) DB::table('site_settings')->where('key', 'maintenance_enabled')->value('value'),
            'message' => DB::table('site_settings')->where('key', 'maintenance_message')->value('value')
                ?: 'We are making a few improvements. Please check back soon.',
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'maintenance_enabled' => ['nullable', 'boolean'],
            'maintenance_message' => ['required', 'string', 'max:500'],
        ]);

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'maintenance_enabled'],
            ['value' => !empty($data['maintenance_enabled']) ? '1' : '0', 'updated_at' => now()]
        );
        DB::table('site_settings')->updateOrInsert(
            ['key' => 'maintenance_message'],
            ['value' => $data['maintenance_message'], 'updated_at' => now()]
        );
        Cache::forget('site.maintenance.enabled');

        return back()->with('status', !empty($data['maintenance_enabled'])
            ? 'Maintenance mode is now enabled.'
            : 'Maintenance mode is now disabled.');
    }
}
