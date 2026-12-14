<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSpecialization;
use Illuminate\Http\Request;

class AboutSpecializationController extends Controller
{
    public function index()
    {
        $specializations = AboutSpecialization::orderBy('sort_order')
            ->latest()
            ->paginate(15);

        return view('admin.about-specializations.index', compact('specializations'));
    }

    public function create()
    {
        return view('admin.about-specializations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'percentage' => 'required|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        AboutSpecialization::create($validated);

        return redirect()->route('about-specializations.index')
            ->with('success', 'Specialization added successfully.');
    }

    public function edit(AboutSpecialization $aboutSpecialization)
    {
        return view('admin.about-specializations.edit', compact('aboutSpecialization'));
    }

    public function update(Request $request, AboutSpecialization $aboutSpecialization)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'percentage' => 'required|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        $aboutSpecialization->update($validated);

        return redirect()->route('about-specializations.index')
            ->with('success', 'Specialization updated successfully.');
    }

    public function destroy(AboutSpecialization $aboutSpecialization)
    {
        $aboutSpecialization->delete();

        return redirect()->route('about-specializations.index')
            ->with('success', 'Specialization deleted successfully.');
    }
}
