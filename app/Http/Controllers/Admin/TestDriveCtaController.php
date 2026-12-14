<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestDriveCta;
use Illuminate\Http\Request;

class TestDriveCtaController extends Controller
{
    public function edit()
    {
        $cta = TestDriveCta::firstOrCreate(
            ['id' => 1],
            [
                'heading' => 'Discover a website for car dealers that converts visitors to',
                'highlight_text' => 'customers',
                'button_text' => 'Schedule A Test Drive',
                'button_url' => '/contact',
                'status' => true,
            ]
        );

        return view('admin.test-drive-cta.edit', compact('cta'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'heading' => ['required', 'string', 'max:255'],
            'highlight_text' => ['nullable', 'string', 'max:100'],
            'button_text' => ['required', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ]);

        $cta = TestDriveCta::firstOrCreate(['id' => 1]);

        $cta->update([
            ...$validated,
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Test Drive CTA updated successfully.');
    }
}
