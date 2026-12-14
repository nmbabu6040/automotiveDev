<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\Inventory;
use App\Models\Settings;

class TeamController extends Controller
{
    public function index()
    {
        $managementTeam = TeamMember::where('team_type', 'management')
            ->where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        $salesTeam = TeamMember::where('team_type', 'sales')
            ->where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        $googleMaps = Settings::where('google_maps', '!=', null)->first();

        $inventoryQuery = Inventory::where('status', 1);

        $inventoryYears = (clone $inventoryQuery)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $inventoryMakes = (clone $inventoryQuery)
            ->whereNotNull('make')
            ->where('make', '!=', '')
            ->distinct()
            ->orderBy('make')
            ->pluck('make');

        $inventoryModels = (clone $inventoryQuery)
            ->whereNotNull('model')
            ->where('model', '!=', '')
            ->distinct()
            ->orderBy('model')
            ->pluck('model');

        $bodyStyles = (clone $inventoryQuery)
            ->whereNotNull('body_style')
            ->where('body_style', '!=', '')
            ->distinct()
            ->orderBy('body_style')
            ->pluck('body_style');

        $transmissions = (clone $inventoryQuery)
            ->whereNotNull('transmission')
            ->where('transmission', '!=', '')
            ->distinct()
            ->orderBy('transmission')
            ->pluck('transmission');


        return view('frontend.team.index', compact(
            'managementTeam',
            'salesTeam',
            'googleMaps',
            'inventoryYears',
            'inventoryMakes',
            'inventoryModels',
            'bodyStyles',
            'transmissions'

        ));
    }
}
