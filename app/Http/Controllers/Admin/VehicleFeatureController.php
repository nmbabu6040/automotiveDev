<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VehicleFeatureController extends Controller
{
    public function index()
    {
        $features = VehicleFeature::latest()->paginate(15);

        return view('admin.vehicle-features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.vehicle-features.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vehicle_features,name'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = $request->boolean('status');

        VehicleFeature::create($validated);

        return redirect()
            ->route('vehicle-features.index')
            ->with('success', 'Vehicle feature created successfully.');
    }

    public function edit(VehicleFeature $vehicleFeature)
    {
        return view('admin.vehicle-features.edit', compact('vehicleFeature'));
    }

    public function update(Request $request, VehicleFeature $vehicleFeature)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vehicle_features', 'name')->ignore($vehicleFeature->id),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = $request->boolean('status');

        $vehicleFeature->update($validated);

        return redirect()
            ->route('vehicle-features.index')
            ->with('success', 'Vehicle feature updated successfully.');
    }

    public function destroy(VehicleFeature $vehicleFeature)
    {
        $vehicleFeature->delete();

        return redirect()
            ->route('vehicle-features.index')
            ->with('success', 'Vehicle feature deleted successfully.');
    }
}
