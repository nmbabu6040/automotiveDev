<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Inquiry;
use App\Models\ContactMessage;
use App\Models\Settings;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Date Range
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        // Vehicle Statistics
        $totalVehicles = Inventory::count();

        $activeListings = Inventory::where('status', 1)->count();

        $inactiveListings = Inventory::where('status', '!=', 1)->count();

        $thisMonthVehicles = Inventory::where('created_at', '>=', $monthStart)->count();

        // Inquiry Statistics
        $totalInquiries = Inquiry::count();

        $pendingInquiries = Inquiry::where('status', 'pending')->count();

        $processingInquiries = Inquiry::where('status', 'processing')->count();

        $completedInquiries = Inquiry::where('status', 'completed')->count();

        $cancelledInquiries = Inquiry::where('status', 'cancelled')->count();

        $todayInquiries = Inquiry::whereDate('created_at', $today)->count();

        $thisMonthInquiries = Inquiry::where('created_at', '>=', $monthStart)->count();

        // Contact Message Statistics
        $totalContactMessages = ContactMessage::count();

        $unreadContactMessages = ContactMessage::where('is_read', false)->count();

        // Website Maintenance Status
        $maintenanceSettings = Settings::first();

        $maintenanceMode = (bool) ($maintenanceSettings?->maintenance_mode ?? false);

        // Last 6 Months Vehicle Listings
        $monthlyVehicleLabels = [];
        $monthlyVehicleData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $monthlyVehicleLabels[] = $date->format('M Y');

            $monthlyVehicleData[] = Inventory::whereYear(
                'created_at',
                $date->year
            )->whereMonth(
                'created_at',
                $date->month
            )->count();
        }

        // Inquiry Chart
        $inquiryChartLabels = [
            'Pending',
            'Processing',
            'Completed',
            'Cancelled',
        ];

        $inquiryChartData = [
            $pendingInquiries,
            $processingInquiries,
            $completedInquiries,
            $cancelledInquiries,
        ];

        // Recent Vehicles
        $recentInventories = Inventory::with('images')
            ->latest()
            ->take(5)
            ->get();

        // Recent Inquiries
        $recentInquiries = Inquiry::with('inventory')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalVehicles',
            'activeListings',
            'inactiveListings',
            'thisMonthVehicles',
            'totalInquiries',
            'pendingInquiries',
            'processingInquiries',
            'completedInquiries',
            'cancelledInquiries',
            'todayInquiries',
            'thisMonthInquiries',
            'totalContactMessages',
            'unreadContactMessages',
            'maintenanceMode',
            'monthlyVehicleLabels',
            'monthlyVehicleData',
            'inquiryChartLabels',
            'inquiryChartData',
            'recentInventories',
            'recentInquiries'
        ));
    }
}
