<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCounter;
use Illuminate\Http\Request;

class ServiceCounterController extends Controller
{
    public function index()
    {
        $counters = ServiceCounter::orderBy('sort_order')->get();

        return view('admin.counters.index', compact('counters'));
    }

    public function create()
    {
        return view('admin.counters.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:30',
            'suffix' => 'nullable|string|max:30',
            'target_value' => 'required|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        ServiceCounter::create($validated);

        return redirect()
            ->route('counters-crud.index')
            ->with('success', 'Counter created successfully.');
    }

    public function edit(ServiceCounter $serviceCounter)
    {
        return view('admin.counters.edit', [
            'counter' => $serviceCounter,
        ]);
    }

    public function update(Request $request, ServiceCounter $serviceCounter)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:30',
            'suffix' => 'nullable|string|max:30',
            'target_value' => 'required|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        $serviceCounter->update($validated);

        return redirect()
            ->route('counters-crud.index')
            ->with('success', 'Counter updated successfully.');
    }

    public function destroy(ServiceCounter $serviceCounter)
    {
        $serviceCounter->delete();

        return redirect()
            ->route('counters-crud.index')
            ->with('success', 'Counter deleted successfully.');
    }
}
