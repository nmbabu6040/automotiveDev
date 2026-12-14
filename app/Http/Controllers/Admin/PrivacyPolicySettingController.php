<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrivacyPolicySetting;
use Illuminate\Http\Request;

class PrivacyPolicySettingController extends Controller
{
    public function edit()
    {
        $privacyPolicy = PrivacyPolicySetting::firstOrCreate(
            ['id' => 1],
            [
                'banner_title' => 'Privacy Policy',
                'banner_description' => 'Learn how we collect, use, and protect your personal information.',
                'page_title' => 'Privacy Policy',
                'page_description' => 'Your privacy matters to us. Learn how we handle your information.',
                'content' => '',
                'status' => true,
            ]
        );

        return view('admin.privacy-policy-settings.edit', compact('privacyPolicy'));
    }

    public function update(Request $request)
    {
        $privacyPolicy = PrivacyPolicySetting::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_description' => 'nullable|string',
            'page_title' => 'required|string|max:255',
            'page_description' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $validated['status'] = $request->boolean('status');

        $privacyPolicy->update($validated);

        return redirect()
            ->route('privacy-policy-settings.edit')
            ->with('success', 'Privacy Policy page updated successfully.');
    }
}
