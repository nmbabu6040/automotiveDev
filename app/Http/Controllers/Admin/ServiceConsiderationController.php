<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceConsideration;
use Illuminate\Http\Request;

class ServiceConsiderationController extends Controller
{
    public function index()
    {
        $considerations = ServiceConsideration::orderBy('sort_order')
            ->get();

        return view('admin.service-considerations.index', compact('considerations'));
    }

    public function create()
    {
        return view('admin.service-considerations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        ServiceConsideration::create($validated);

        return redirect()
            ->route('service-considerations.index')
            ->with('success', 'Consideration added successfully.');
    }

    public function edit(ServiceConsideration $serviceConsideration)
    {
        return view('admin.service-considerations.edit', compact('serviceConsideration'));
    }

    public function update(Request $request, ServiceConsideration $serviceConsideration)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        $serviceConsideration->update($validated);

        return redirect()
            ->route('service-considerations.index')
            ->with('success', 'Consideration updated successfully.');
    }

    public function destroy(ServiceConsideration $serviceConsideration)
    {
        $serviceConsideration->delete();

        return redirect()
            ->route('service-considerations.index')
            ->with('success', 'Consideration deleted successfully.');
    }
}
