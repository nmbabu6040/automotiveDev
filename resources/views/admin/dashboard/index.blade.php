@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Dashboard Topbar --}}
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div>
                <h5 class="mb-1 fw-bold">Dashboard</h5>
                <small class="text-muted">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">

            <a href="{{ route('contact-messages.index') }}" class="btn btn-light position-relative" title="Contact Messages">
                <i class="bi bi-envelope fs-5"></i>

                @if ($unreadContactMessages > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $unreadContactMessages }}
                    </span>
                @endif
            </a>

            {{-- Admin Theme Toggle --}}
            <button type="button" class="admin-theme-toggle" id="adminThemeToggle" title="Change Admin Theme"
                aria-label="Toggle admin theme">
                <i class="bi bi-moon-stars-fill"></i>
            </button>

            {{-- Admin Profile --}}
            <div class="d-flex align-items-center gap-2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=2563eb&color=fff"
                    width="40" height="40" class="rounded-circle" alt="Admin">

                <div class="d-none d-sm-block">
                    <strong class="d-block">{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <small class="text-muted">
                        {{ auth()->user()->getRoleNames()->map(fn($role) => ucfirst($role))->implode(', ') ?: 'No Role Assigned' }}
                    </small>
                </div>
            </div>

        </div>
    </div>

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Business Overview</h4>
            <p class="text-muted mb-0">
                Monitor your vehicle inventory, customer inquiries and website activities.
            </p>
        </div>

        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->format('l, d M Y') }}
        </div>
    </div>

    {{-- Website Status Alert --}}
    @if ($maintenanceMode)
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <i class="bi bi-cone-striped me-2"></i>
                <strong>Maintenance Mode is ON.</strong>
                <span class="d-block small mt-1">
                    Your public website is currently showing the maintenance page.
                </span>
            </div>

            <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-warning">
                Manage Maintenance <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    @else
        <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <i class="bi bi-globe me-2"></i>
                <strong>Your Website is Live.</strong>
                <span class="d-block small mt-1">
                    Visitors can access your public website normally.
                </span>
            </div>

            <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-outline-success">
                Maintenance Settings <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        {{-- Total Vehicles --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Vehicles</span>
                        <div class="stat-value">{{ number_format($totalVehicles) }}</div>
                    </div>

                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-success">
                        <i class="bi bi-check-circle"></i>
                        {{ number_format($activeListings) }} Active
                    </span>

                    <span class="text-muted">
                        {{ number_format($inactiveListings) }} Inactive
                    </span>
                </div>
            </div>
        </div>

        {{-- New Vehicles This Month --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">New Vehicles This Month</span>
                        <div class="stat-value">{{ number_format($thisMonthVehicles) }}</div>
                    </div>

                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-muted">New inventory added this month</span>
                </div>
            </div>
        </div>

        {{-- Total Inquiries --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Inquiries</span>
                        <div class="stat-value">{{ number_format($totalInquiries) }}</div>
                    </div>

                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-chat-square-text"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-warning">
                        {{ number_format($pendingInquiries) }} Pending
                    </span>

                    <span class="text-muted">
                        {{ number_format($processingInquiries) }} Processing
                    </span>
                </div>
            </div>
        </div>

        {{-- This Month Inquiries --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Inquiries This Month</span>
                        <div class="stat-value">{{ number_format($thisMonthInquiries) }}</div>
                    </div>

                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-success">
                        {{ number_format($todayInquiries) }} Received Today
                    </span>
                </div>
            </div>
        </div>

        {{-- Pending Inquiries --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Pending Inquiries</span>
                        <div class="stat-value">{{ number_format($pendingInquiries) }}</div>
                    </div>

                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <a href="{{ route('inquiries.index') }}" class="text-primary text-decoration-none">
                        Review Pending <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Completed Inquiries --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Completed Inquiries</span>
                        <div class="stat-value">{{ number_format($completedInquiries) }}</div>
                    </div>

                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-muted">Successfully completed</span>
                </div>
            </div>
        </div>

        {{-- Contact Messages --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Contact Messages</span>
                        <div class="stat-value">{{ number_format($totalContactMessages) }}</div>
                    </div>

                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <span class="text-danger">
                        {{ number_format($unreadContactMessages) }} Unread
                    </span>

                    <a href="{{ route('contact-messages.index') }}" class="text-primary text-decoration-none ms-auto">
                        View <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Website Status --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Website Status</span>

                        <div class="mt-2">
                            @if ($maintenanceMode)
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="bi bi-cone-striped me-1"></i> Maintenance
                                </span>
                            @else
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle me-1"></i> Live
                                </span>
                            @endif
                        </div>
                    </div>

                    <div
                        class="stat-icon {{ $maintenanceMode ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success' }}">
                        <i class="bi bi-globe"></i>
                    </div>
                </div>

                <div class="dashboard-stat-footer">
                    <a href="{{ route('maintenance.index') }}" class="text-primary text-decoration-none">
                        Manage Website Status <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Charts --}}
    <div class="row g-3 mb-4">

        {{-- Vehicle Listings Chart --}}
        <div class="col-lg-8">
            <div class="content-card dashboard-chart-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">Vehicle Listings Overview</h6>
                        <small class="text-muted">Monthly vehicle listing activities for the last 6 months</small>
                    </div>

                    <span class="dashboard-chart-label">
                        <i class="bi bi-circle-fill text-primary"></i>
                        New Listings
                    </span>
                </div>

                <div class="chart-container">
                    <canvas id="vehicleChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Inquiry Chart --}}
        <div class="col-lg-4">
            <div class="content-card dashboard-chart-card">
                <div class="mb-4">
                    <h6 class="fw-bold mb-1">Inquiry Overview</h6>
                    <small class="text-muted">Customer inquiry status breakdown</small>
                </div>

                <div class="inquiry-chart-container">
                    <canvas id="inquiryChart"></canvas>
                </div>

                @php
                    $totalChartInquiries = array_sum($inquiryChartData);

                    $legendColors = ['bg-warning', 'bg-info', 'bg-success', 'bg-danger'];
                @endphp

                <div class="inquiry-legend mt-4">
                    @foreach ($inquiryChartLabels as $index => $label)
                        @php
                            $percentage =
                                $totalChartInquiries > 0
                                    ? round(($inquiryChartData[$index] / $totalChartInquiries) * 100)
                                    : 0;
                        @endphp

                        <div>
                            <span class="legend-dot {{ $legendColors[$index] }}"></span>
                            <span>{{ $label }}</span>

                            <strong>
                                {{ number_format($inquiryChartData[$index]) }}
                                ({{ $percentage }}%)
                            </strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- Quick Access --}}
    <div class="content-card mb-4">
        <div class="mb-3">
            <h6 class="fw-bold mb-1">Quick Access</h6>
            <small class="text-muted">Quickly access frequently used management sections</small>
        </div>

        <div class="row g-3">

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('inventories.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-primary-subtle text-primary">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <span>Inventory</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('hero-slides.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-info-subtle text-info">
                        <i class="bi bi-images"></i>
                    </div>
                    <span>Hero Slides</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('inquiries.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-warning-subtle text-warning">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <span>Inquiries</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('blogs.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-success-subtle text-success">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <span>Blog Management</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('team-members.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-danger-subtle text-danger">
                        <i class="bi bi-people"></i>
                    </div>
                    <span>Team Members</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('settings.edit') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-secondary-subtle text-secondary">
                        <i class="bi bi-gear"></i>
                    </div>
                    <span>Website Settings</span>
                </a>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('maintenance.index') }}" class="quick-access-item">
                    <div class="quick-access-icon bg-warning-subtle text-warning">
                        <i class="bi bi-cone-striped"></i>
                    </div>
                    <span>Maintenance</span>
                </a>
            </div>

        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="row g-3 mb-4">

        {{-- Recent Vehicles --}}
        <div class="col-lg-7">
            <div class="content-card h-100">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">Recent Vehicle Listings</h6>
                        <small class="text-muted">Latest vehicles added to your inventory</small>
                    </div>

                    <a href="{{ route('inventories.index') }}" class="text-primary text-decoration-none small">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table mb-0">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Year</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentInventories as $inventory)
                                @php
                                    $primaryImage =
                                        $inventory->images->firstWhere('is_primary', 1) ?? $inventory->images->first();

                                    $vehicleImage = $primaryImage
                                        ? asset('storage/' . $primaryImage->image)
                                        : asset('frontend/images/no-image.png');
                                @endphp

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $vehicleImage }}" class="dashboard-car-img"
                                                alt="{{ $inventory->name }}">

                                            <div>
                                                <strong class="d-block">
                                                    {{ $inventory->name }}
                                                </strong>

                                                <small class="text-muted">
                                                    {{ $inventory->stock_number ?? 'N/A' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $inventory->year ?? 'N/A' }}</td>

                                    <td>
                                        ৳ {{ number_format($inventory->sale_price ?: $inventory->price ?? 0) }}
                                    </td>

                                    <td>
                                        @if ($inventory->status == 1)
                                            <span class="status-badge status-active">Active</span>
                                        @else
                                            <span class="status-badge status-inactive">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-car-front fs-3 d-block mb-2"></i>
                                        No vehicles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- Recent Inquiries --}}
        <div class="col-lg-5">
            <div class="content-card h-100">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">Recent Inquiries</h6>
                        <small class="text-muted">Latest customer requests</small>
                    </div>

                    <a href="{{ route('inquiries.index') }}" class="text-primary text-decoration-none small">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="recent-inquiry-list">

                    @forelse ($recentInquiries as $inquiry)
                        @php
                            $nameParts = explode(' ', trim($inquiry->name));

                            $initials = collect($nameParts)
                                ->filter()
                                ->take(2)
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');

                            $statusColors = [
                                'pending' => 'status-pending',
                                'processing' => 'status-processing',
                                'completed' => 'status-active',
                                'cancelled' => 'status-inactive',
                            ];

                            $statusClass = $statusColors[$inquiry->status] ?? 'status-inactive';
                        @endphp

                        <div class="recent-inquiry-item">
                            <div class="inquiry-avatar bg-primary-subtle text-primary">
                                {{ $initials ?: 'NA' }}
                            </div>

                            <div class="flex-grow-1">
                                <strong>{{ $inquiry->name }}</strong>

                                <small class="d-block text-muted">
                                    {{ $inquiry->inventory?->name ?? ucfirst($inquiry->inquiry_type ?? 'General Inquiry') }}
                                </small>

                                <small class="text-muted">
                                    {{ $inquiry->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst($inquiry->status ?? 'Unknown') }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-chat-square-text fs-3 d-block mb-2"></i>
                            No inquiries found.
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

    </div>

@endsection

{{-- Dashboard Styles --}}
@push('styles')
    <style>
        .dashboard-stat {
            height: 100%;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .dashboard-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(23, 32, 51, .07);
        }

        .dashboard-stat .stat-value {
            font-size: 27px;
            font-weight: 700;
            margin: 12px 0 8px;
            color: var(--bs-emphasis-color, #172033);
        }

        .dashboard-stat-footer {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
            font-size: 11px;
            margin-top: 10px;
        }

        .dashboard-chart-card {
            min-height: 350px;
        }

        .dashboard-chart-label {
            font-size: 12px;
            color: #778399;
        }

        .dashboard-chart-label i {
            font-size: 9px;
            margin-right: 4px;
        }

        .chart-container {
            position: relative;
            height: 260px;
            width: 100%;
        }

        .inquiry-chart-container {
            position: relative;
            max-width: 230px;
            height: 210px;
            margin: 0 auto;
        }

        .inquiry-legend>div {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 12px;
            font-size: 13px;
            color: #667085;
        }

        .inquiry-legend strong {
            margin-left: auto;
            color: var(--bs-emphasis-color, #263248);
            font-size: 12px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .quick-access-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 115px;
            padding: 15px 8px;
            border: 1px solid var(--bs-border-color, #edf0f5);
            border-radius: 11px;
            text-decoration: none;
            color: var(--bs-emphasis-color, #263248);
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            transition: all .25s ease;
        }

        .quick-access-item:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: rgba(37, 99, 235, .04);
            transform: translateY(-3px);
        }

        .quick-access-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 21px;
        }

        .dashboard-table th {
            white-space: nowrap;
            font-size: 11px;
        }

        .dashboard-table td {
            white-space: nowrap;
            font-size: 12px;
            vertical-align: middle;
        }

        .dashboard-car-img {
            width: 43px;
            height: 38px;
            border-radius: 7px;
            object-fit: cover;
        }

        .dashboard-table strong {
            font-size: 12px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .recent-inquiry-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 0;
            border-bottom: 1px solid var(--bs-border-color, #edf0f5);
        }

        .recent-inquiry-item:last-child {
            border-bottom: 0;
        }

        .inquiry-avatar {
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 11px;
            font-weight: 700;
        }

        .recent-inquiry-item strong {
            font-size: 12px;
        }

        .recent-inquiry-item small {
            font-size: 10px;
            line-height: 1.5;
        }

        @media(max-width: 575px) {
            .dashboard-stat .stat-value {
                font-size: 23px;
            }

            .dashboard-chart-card {
                padding: 15px;
            }

            .chart-container {
                height: 220px;
            }

            .recent-inquiry-item {
                gap: 8px;
            }
        }
    </style>
@endpush

{{-- Dashboard Scripts --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Vehicle Listings Chart
            const vehicleCanvas = document.getElementById('vehicleChart');

            if (vehicleCanvas) {
                new Chart(vehicleCanvas, {
                    type: 'line',

                    data: {
                        labels: @json($monthlyVehicleLabels),

                        datasets: [{
                            label: 'New Listings',
                            data: @json($monthlyVehicleData),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.10)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#2563eb'
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#172033',
                                padding: 12,
                                displayColors: false
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#8994a7'
                                }
                            },

                            y: {
                                beginAtZero: true,

                                grid: {
                                    color: '#edf0f5'
                                },

                                ticks: {
                                    color: '#8994a7',
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // Inquiry Status Chart
            const inquiryCanvas = document.getElementById('inquiryChart');

            if (inquiryCanvas) {
                new Chart(inquiryCanvas, {
                    type: 'doughnut',

                    data: {
                        labels: @json($inquiryChartLabels),

                        datasets: [{
                            data: @json($inquiryChartData),

                            backgroundColor: [
                                '#f59e0b',
                                '#3b82f6',
                                '#16a34a',
                                '#dc3545'
                            ],

                            borderWidth: 0,
                            hoverOffset: 5
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#172033',
                                padding: 12
                            }
                        }
                    }
                });
            }

        });
    </script>
@endpush
