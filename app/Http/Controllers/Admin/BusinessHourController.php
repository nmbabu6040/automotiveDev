<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use Illuminate\Http\Request;

class BusinessHourController extends Controller
{
    public function index()
    {
        $businessHours = BusinessHour::orderBy('department')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.business-hours.index', compact('businessHours'));
    }

    public function create()
    {
        return view('admin.business-hours.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string|max:255',
            'day' => 'required|string|max:255',
            'opening_time' => 'nullable|string|max:255',
            'closing_time' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_closed'] = $request->boolean('is_closed');
        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        BusinessHour::create($validated);

        return redirect()->route('business-hours.index')
            ->with('success', 'Business hour added successfully.');
    }

    public function edit(BusinessHour $businessHour)
    {
        return view('admin.business-hours.edit', compact('businessHour'));
    }

    public function update(Request $request, BusinessHour $businessHour)
    {
        $validated = $request->validate([
            'department' => 'required|string|max:255',
            'day' => 'required|string|max:255',
            'opening_time' => 'nullable|string|max:255',
            'closing_time' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_closed'] = $request->boolean('is_closed');
        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $businessHour->update($validated);

        return redirect()->route('business-hours.index')
            ->with('success', 'Business hour updated successfully.');
    }

    public function destroy(BusinessHour $businessHour)
    {
        $businessHour->delete();

        return redirect()->route('business-hours.index')
            ->with('success', 'Business hour deleted successfully.');
    }
}
