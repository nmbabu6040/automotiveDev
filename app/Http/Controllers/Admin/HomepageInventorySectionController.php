<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageInventorySection;
use Illuminate\Http\Request;

class HomepageInventorySectionController extends Controller
{
    public function edit()
    {
        $section = HomepageInventorySection::firstOrCreate(
            ['id' => 1],
            [
                'heading' => 'WELCOME',
                'sub_heading' => 'TO YOUR NEW WEBSITE',
                'description_one' => '',
                'description_two' => '',
                'status' => true,
            ]
        );

        return view('admin.homepage-inventory-section.edit', compact('section'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'heading' => ['required', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'description_one' => ['nullable', 'string'],
            'highlight_one' => ['nullable', 'string', 'max:255'],
            'description_two' => ['nullable', 'string'],
            'highlight_two' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
        ]);

        $section = HomepageInventorySection::firstOrCreate(['id' => 1]);

        $validated['status'] = $request->boolean('status');

        $section->update($validated);

        return back()->with('success', 'Homepage inventory section updated successfully.');
    }
}
