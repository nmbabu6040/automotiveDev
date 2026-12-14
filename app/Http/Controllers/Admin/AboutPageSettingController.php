<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutPageSettingController extends Controller
{
    public function index()
    {
        $aboutSettings = AboutPageSetting::latest()->paginate(15);

        return view('admin.about-page-settings.index', compact('aboutSettings'));
    }

    public function create()
    {
        return view('admin.about-page-settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'banner_title' => 'nullable|string|max:255',
            'banner_description' => 'nullable|string',
            'mission_title' => 'nullable|string|max:255',
            'mission_content' => 'nullable|string',
            'mission_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('mission_image')) {
            $validated['mission_image'] = $request->file('mission_image')
                ->store('about', 'public');
        }

        $validated['status'] = $request->boolean('status');

        AboutPageSetting::create($validated);

        return redirect()->route('about-page-settings.index')
            ->with('success', 'About page settings created successfully.');
    }

    public function edit(AboutPageSetting $aboutPageSetting)
    {
        return view('admin.about-page-settings.edit', compact('aboutPageSetting'));
    }

    public function update(Request $request, AboutPageSetting $aboutPageSetting)
    {
        $validated = $request->validate([
            'banner_title' => 'nullable|string|max:255',
            'banner_description' => 'nullable|string',
            'mission_title' => 'nullable|string|max:255',
            'mission_content' => 'nullable|string',
            'mission_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Remove image checkbox checked থাকলে
        if ($request->boolean('remove_mission_image')) {
            if ($aboutPageSetting->mission_image) {
                Storage::disk('public')->delete($aboutPageSetting->mission_image);
            }

            $validated['mission_image'] = null;
        }

        // নতুন image upload করলে আগের image replace হবে
        if ($request->hasFile('mission_image')) {
            if ($aboutPageSetting->mission_image) {
                Storage::disk('public')->delete($aboutPageSetting->mission_image);
            }

            $validated['mission_image'] = $request->file('mission_image')
                ->store('about', 'public');
        }

        $validated['status'] = $request->boolean('status');

        $aboutPageSetting->update($validated);

        return redirect()->route('about-page-settings.index')
            ->with('success', 'About page settings updated successfully.');
    }

    public function destroy(AboutPageSetting $aboutPageSetting)
    {
        if ($aboutPageSetting->mission_image) {
            Storage::disk('public')->delete($aboutPageSetting->mission_image);
        }

        $aboutPageSetting->delete();

        return redirect()->route('about-page-settings.index')
            ->with('success', 'About page settings deleted successfully.');
    }
}
