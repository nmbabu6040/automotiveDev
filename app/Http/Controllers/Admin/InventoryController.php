<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryImage;
use App\Models\VehicleFeature;
use Illuminate\Http\Request;
use App\Models\VehicleSpecification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('stock_number', 'like', "%{$search}%")
                        ->orWhere('vin_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventories.index', compact('inventories'));
    }

    public function create()
    {
        $features = VehicleFeature::where('status', 1)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('admin.inventories.create', compact('features'));
    }

    public function store(Request $request)
    {
        // Remove completely empty specification rows.
        $this->prepareSpecifications($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'stock_number' => ['required', 'string', 'max:255', 'unique:inventories,stock_number'],
            'vin_number' => ['nullable', 'string', 'max:255', 'unique:inventories,vin_number'],

            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],

            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],

            'body_style' => ['nullable', 'string', 'max:255'],
            'engine' => ['nullable', 'string', 'max:255'],
            'transmission' => ['nullable', 'string', 'max:255'],
            'drivetrain' => ['nullable', 'string', 'max:255'],
            'exterior_color' => ['nullable', 'string', 'max:255'],
            'interior_color' => ['nullable', 'string', 'max:255'],

            'mileage' => ['nullable', 'integer', 'min:0'],
            'doors' => ['nullable', 'integer', 'min:1'],
            'passengers' => ['nullable', 'integer', 'min:1'],

            'fuel_type' => ['nullable', 'string', 'max:255'],
            'fuel_mileage' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', Rule::in(['new', 'used', 'certified'])],

            'owners' => ['nullable', 'string', 'max:255'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'city_mpg' => ['nullable', 'numeric', 'min:0'],
            'highway_mpg' => ['nullable', 'numeric', 'min:0'],

            'location' => ['nullable', 'string', 'max:255'],
            'map_embed_url' => ['nullable', 'url', 'max:2000'],
            'other_comments' => ['nullable', 'string'],

            'brochure' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'video_url' => ['nullable', 'url', 'max:2000'],

            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],

            'features' => ['nullable', 'array'],
            'features.*' => ['integer', 'exists:vehicle_features,id'],

            'year'  => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'make'  => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],

            'is_certified' => ['nullable', 'boolean'],
            'is_carfax_verified' => ['nullable', 'boolean'],

            // Technical Specifications
            'specifications' => ['nullable', 'array'],
            'specifications.*.group_name' => ['required', 'string', 'max:100'],
            'specifications.*.specification_name' => ['required', 'string', 'max:150'],
            'specifications.*.specification_value' => ['required', 'string', 'max:255'],
            'specifications.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Inventory::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['mileage'] = $validated['mileage'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['status'] = $request->boolean('status');

        $featureIds = $validated['features'] ?? [];
        $specifications = $validated['specifications'] ?? [];

        unset($validated['features'], $validated['specifications']);

        if ($request->hasFile('brochure')) {
            $validated['brochure'] = $request->file('brochure')
                ->store('vehicle-brochures', 'public');
        }

        $inventory = Inventory::create($validated);

        $inventory->features()->sync($featureIds);

        foreach ($specifications as $specification) {
            $inventory->specifications()->create([
                'group_name' => $specification['group_name'],
                'specification_name' => $specification['specification_name'],
                'specification_value' => $specification['specification_value'],
                'sort_order' => $specification['sort_order'] ?? 0,
            ]);
        }

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Vehicle added successfully.');
    }

    public function edit(Inventory $inventory)
    {
        $inventory->load([
            'images',
            'features',
            'specifications',
        ]);

        $features = VehicleFeature::where('status', 1)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('admin.inventories.edit', compact('inventory', 'features'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $this->prepareSpecifications($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'stock_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventories', 'stock_number')->ignore($inventory->id),
            ],

            'vin_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('inventories', 'vin_number')->ignore($inventory->id),
            ],

            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],

            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],

            'body_style' => ['nullable', 'string', 'max:255'],
            'engine' => ['nullable', 'string', 'max:255'],
            'transmission' => ['nullable', 'string', 'max:255'],
            'drivetrain' => ['nullable', 'string', 'max:255'],
            'exterior_color' => ['nullable', 'string', 'max:255'],
            'interior_color' => ['nullable', 'string', 'max:255'],

            'mileage' => ['nullable', 'integer', 'min:0'],
            'doors' => ['nullable', 'integer', 'min:1'],
            'passengers' => ['nullable', 'integer', 'min:1'],

            'fuel_type' => ['nullable', 'string', 'max:255'],
            'fuel_mileage' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', Rule::in(['new', 'used', 'certified'])],

            'owners' => ['nullable', 'string', 'max:255'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'city_mpg' => ['nullable', 'numeric', 'min:0'],
            'highway_mpg' => ['nullable', 'numeric', 'min:0'],

            'location' => ['nullable', 'string', 'max:255'],
            'map_embed_url' => ['nullable', 'url', 'max:2000'],
            'other_comments' => ['nullable', 'string'],

            'brochure' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'video_url' => ['nullable', 'url', 'max:2000'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],

            'features' => ['nullable', 'array'],
            'features.*' => ['integer', 'exists:vehicle_features,id'],

            'year'  => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'make'  => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],

            'is_certified' => ['nullable', 'boolean'],
            'is_carfax_verified' => ['nullable', 'boolean'],

            // Technical Specifications
            'specifications' => ['nullable', 'array'],
            'specifications.*.group_name' => ['required', 'string', 'max:100'],
            'specifications.*.specification_name' => ['required', 'string', 'max:150'],
            'specifications.*.specification_value' => ['required', 'string', 'max:255'],
            'specifications.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['mileage'] = $validated['mileage'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['status'] = $request->boolean('status');

        $featureIds = $validated['features'] ?? [];
        $specifications = $validated['specifications'] ?? [];

        unset($validated['features'], $validated['specifications']);

        if ($request->hasFile('brochure')) {
            if ($inventory->brochure) {
                Storage::disk('public')->delete($inventory->brochure);
            }

            $validated['brochure'] = $request->file('brochure')
                ->store('vehicle-brochures', 'public');
        }

        $inventory->update($validated);

        $inventory->features()->sync($featureIds);

        // Replace existing technical specifications.
        if ($request->has('specifications')) {
            $inventory->specifications()->delete();

            foreach ($specifications as $specification) {
                $inventory->specifications()->create([
                    'group_name' => $specification['group_name'],
                    'specification_name' => $specification['specification_name'],
                    'specification_value' => $specification['specification_value'],
                    'sort_order' => $specification['sort_order'] ?? 0,
                ]);
            }
        }

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Remove completely empty specification rows before validation.
     */
    private function prepareSpecifications(Request $request): void
    {
        if (!$request->has('specifications')) {
            return;
        }

        $rows = collect($request->input('specifications', []))
            ->filter(function ($row) {
                return collect($row)->contains(fn($value) => filled($value));
            })
            ->values()
            ->all();

        $request->merge([
            'specifications' => $rows,
        ]);
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Vehicle deleted successfully.');
    }

    public function uploadImages(Request $request, Inventory $inventory)
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $hasPrimary = $inventory->images()
            ->where('is_primary', true)
            ->exists();

        foreach ($request->file('images') as $file) {
            $path = $file->store('vehicles/' . $inventory->id, 'public');

            $inventory->images()->create([
                'image' => $path,
                'is_primary' => !$hasPrimary,
                'sort_order' => $inventory->images()->count(),
            ]);

            $hasPrimary = true;
        }

        return back()->with('success', 'Vehicle images uploaded successfully.');
    }

    public function deleteImage(Inventory $inventory, InventoryImage $image)
    {
        abort_unless($image->inventory_id === $inventory->id, 404);

        $wasPrimary = $image->is_primary;

        Storage::disk('public')->delete($image->image);

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $inventory->images()
                ->oldest('sort_order')
                ->first();

            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Vehicle image deleted successfully.');
    }

    public function setPrimaryImage(Inventory $inventory, InventoryImage $image)
    {
        abort_unless($image->inventory_id === $inventory->id, 404);

        $inventory->images()->update(['is_primary' => false]);

        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary image updated successfully.');
    }
}
