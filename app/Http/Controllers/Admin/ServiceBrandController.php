<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceBrandController extends Controller
{
    public function index()
    {
        $brands = ServiceBrand::orderBy('sort_order')->get();

        return view('admin.service-brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.service-brands.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['logo'] = $request->file('logo')->store('service-brands', 'public');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        ServiceBrand::create($validated);

        return redirect()
            ->route('service-brands.index')
            ->with('success', 'Brand added successfully.');
    }

    public function edit(ServiceBrand $serviceBrand)
    {
        return view('admin.service-brands.edit', compact('serviceBrand'));
    }

    public function update(Request $request, ServiceBrand $serviceBrand)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($serviceBrand->logo) {
                Storage::disk('public')->delete($serviceBrand->logo);
            }

            $validated['logo'] = $request->file('logo')->store('service-brands', 'public');
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = $request->boolean('status');

        $serviceBrand->update($validated);

        return redirect()
            ->route('service-brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    public function destroy(ServiceBrand $serviceBrand)
    {
        if ($serviceBrand->logo) {
            Storage::disk('public')->delete($serviceBrand->logo);
        }

        $serviceBrand->delete();

        return redirect()
            ->route('service-brands.index')
            ->with('success', 'Brand deleted successfully.');
    }
}
