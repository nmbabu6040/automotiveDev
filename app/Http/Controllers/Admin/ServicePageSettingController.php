<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePageSetting;
use Illuminate\Http\Request;

class ServicePageSettingController extends Controller
{
    public function edit()
    {
        $setting = ServicePageSetting::firstOrCreate(
            ['id' => 1],
            [
                'banner_title' => 'Service',
                'banner_subtitle' => 'There are no traffic jams along the extra mile',
                'main_heading' => 'WHAT CAN WE DO FOR YOU?',
            ]
        );

        return view('admin.service-page-settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_subtitle' => 'nullable|string|max:255',
            'main_heading' => 'nullable|string|max:255',
            'main_description' => 'nullable|string',
            'second_description' => 'nullable|string',
        ]);

        $setting = ServicePageSetting::firstOrCreate(['id' => 1]);

        $setting->update($validated);

        return redirect()
            ->route('service-page-settings.edit')
            ->with('success', 'Service page settings updated successfully.');
    }
}
