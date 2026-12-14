<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MaintenanceController extends Controller
{
    public function index()
    {
        $settings = Settings::firstOrCreate([]);

        return view('admin.maintenance.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'maintenance_mode' => ['nullable', 'boolean'],
            'maintenance_message' => ['nullable', 'string', 'max:1000'],
        ]);

        $settings = Settings::firstOrCreate([]);

        $settings->update([
            'maintenance_mode' => $request->boolean('maintenance_mode'),
            'maintenance_message' => $validated['maintenance_message'] ?? null,
        ]);

        Cache::forget('site_settings');

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance settings updated successfully.');
    }
}
