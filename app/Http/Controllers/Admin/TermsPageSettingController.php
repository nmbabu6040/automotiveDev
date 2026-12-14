<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermsPageSetting;
use Illuminate\Http\Request;

class TermsPageSettingController extends Controller
{
    public function edit()
    {
        $termsPage = TermsPageSetting::firstOrCreate(
            ['id' => 1],
            [
                'banner_title' => 'Terms and Conditions',
                'banner_description' => 'Please read our terms and conditions carefully.',
                'page_title' => 'Terms & Conditions',
                'page_description' => 'Our policies and guidelines for using our services.',
                'content' => '',
                'status' => true,
            ]
        );

        return view('admin.terms-page-settings.edit', compact('termsPage'));
    }

    public function update(Request $request)
    {
        $termsPage = TermsPageSetting::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_description' => 'nullable|string',
            'page_title' => 'required|string|max:255',
            'page_description' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $validated['status'] = $request->boolean('status');

        $termsPage->update($validated);

        return redirect()
            ->route('terms-page-settings.edit')
            ->with('success', 'Terms and Conditions page updated successfully.');
    }
}
