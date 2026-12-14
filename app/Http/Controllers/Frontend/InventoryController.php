<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\VehicleSpecification;

class InventoryController extends Controller
{
    public function show(Inventory $inventory)
    {
        abort_unless($inventory->status, 404);

        $inventory->load([
            'images',
            'features',
            'specifications',
        ]);

        // Technical Specifications Group
        $technicalGroups = $inventory->specifications
            ->sortBy('sort_order')
            ->groupBy('group_name');

        $previousInventory = Inventory::where('status', 1)
            ->where('id', '<', $inventory->id)
            ->latest('id')
            ->first();

        $nextInventory = Inventory::where('status', 1)
            ->where('id', '>', $inventory->id)
            ->oldest('id')
            ->first();

        $recentVehicles = Inventory::where('status', 1)
            ->where('id', '!=', $inventory->id)
            ->with('images')
            ->latest()
            ->take(10)
            ->get();

        return view('frontend.inventories.show', compact(
            'inventory',
            'technicalGroups',
            'previousInventory',
            'nextInventory',
            'recentVehicles'
        ));
    }

    public function compare(Request $request)
    {
        $ids = collect(explode(',', $request->query('ids', '')))
            ->filter(fn($id) => ctype_digit($id))
            ->unique()
            ->take(3);

        if ($ids->count() < 2) {
            return redirect()->route('inventory')
                ->with('error', 'Please select at least 2 vehicles to compare.');
        }

        $inventories = Inventory::where('status', 1)
            ->whereIn('id', $ids)
            ->with(['images', 'features', 'specifications'])
            ->get();

        if ($inventories->count() < 2) {
            return redirect()->route('inventory')
                ->with('error', 'Selected vehicles are not available.');
        }

        return view('frontend.inventories.compare', compact('inventories'));
    }
}
