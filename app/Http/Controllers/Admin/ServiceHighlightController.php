<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceHighlight;
use Illuminate\Http\Request;

class ServiceHighlightController extends Controller
{
    public function index()
    {
        $highlights = ServiceHighlight::orderBy('sort_order')->get();

        return view('admin.service-highlights.index', compact('highlights'));
    }

    public function create()
    {
        return view('admin.service-highlights.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        ServiceHighlight::create($validated);

        return redirect()
            ->route('service-highlights.index')
            ->with('success', 'Service highlight added successfully.');
    }

    public function edit(ServiceHighlight $serviceHighlight)
    {
        return view('admin.service-highlights.edit', compact('serviceHighlight'));
    }

    public function update(Request $request, ServiceHighlight $serviceHighlight)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        $serviceHighlight->update($validated);

        return redirect()
            ->route('service-highlights.index')
            ->with('success', 'Service highlight updated successfully.');
    }

    public function destroy(ServiceHighlight $serviceHighlight)
    {
        $serviceHighlight->delete();

        return redirect()
            ->route('service-highlights.index')
            ->with('success', 'Service highlight deleted successfully.');
    }
}
