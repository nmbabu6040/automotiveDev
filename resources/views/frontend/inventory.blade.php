@extends('layouts.frontend')

@section('title', 'Inventory')

@section('content')
    <!-- page banner part  -->
    <section class="pagebanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Inventory</h4>
                            <p>Unlimited Listings, Any Vehicle Type</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>Inventory</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- main inventory block  -->
    <section class="inventoryBlock">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="col-12">

                        <div class="inventoryContentBox mb-4">

                            <form action="{{ route('inventory') }}" method="GET" id="inventoryFilterForm">

                                {{-- Listing Header & Sorting --}}
                                <div class="listingCar d-flex justify-content-between mb-4">

                                    <h4>
                                        <span>{{ $inventories->total() }} Vehicles matching:</span>
                                        All listing
                                    </h4>

                                    <h4>
                                        Short by:
                                        <span>
                                            <select name="sort" id="sortFilter" onchange="this.form.submit()">

                                                <option value="price_asc"
                                                    {{ request('sort', 'price_asc') == 'price_asc' ? 'selected' : '' }}>
                                                    Price ascending
                                                </option>

                                                <option value="price_desc"
                                                    {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                                    Price descending
                                                </option>

                                                <option value="year_desc"
                                                    {{ request('sort') == 'year_desc' ? 'selected' : '' }}>
                                                    Newest Year
                                                </option>

                                                <option value="mileage_asc"
                                                    {{ request('sort') == 'mileage_asc' ? 'selected' : '' }}>
                                                    Mileage low to high
                                                </option>

                                                <option value="mileage_desc"
                                                    {{ request('sort') == 'mileage_desc' ? 'selected' : '' }}>
                                                    Mileage high to low
                                                </option>

                                            </select>
                                        </span>
                                    </h4>

                                </div>

                                <ul class="d-flex flex-wrap gap-2">

                                    {{-- Year --}}
                                    <li>
                                        <select name="year" onchange="this.form.submit()">
                                            <option value="">All Years</option>

                                            @foreach ($years as $year)
                                                <option value="{{ $year }}"
                                                    {{ request('year') == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Make --}}
                                    <li>
                                        <select name="make" onchange="this.form.submit()">
                                            <option value="">All Makes</option>

                                            @foreach ($makes as $make)
                                                <option value="{{ $make }}"
                                                    {{ request('make') == $make ? 'selected' : '' }}>
                                                    {{ $make }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Model --}}
                                    <li>
                                        <select name="model" onchange="this.form.submit()">
                                            <option value="">All Models</option>

                                            @foreach ($models as $model)
                                                <option value="{{ $model }}"
                                                    {{ request('model') == $model ? 'selected' : '' }}>
                                                    {{ $model }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Body Style --}}
                                    <li>
                                        <select name="body_style" onchange="this.form.submit()">
                                            <option value="">All Body Styles</option>

                                            @foreach ($bodyStyles as $bodyStyle)
                                                <option value="{{ $bodyStyle }}"
                                                    {{ request('body_style') == $bodyStyle ? 'selected' : '' }}>
                                                    {{ $bodyStyle }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Mileage --}}
                                    <li>
                                        <select name="mileage" onchange="this.form.submit()">
                                            <option value="">All Mileage</option>

                                            <option value="0-10000"
                                                {{ request('mileage') == '0-10000' ? 'selected' : '' }}>
                                                0 - 10,000
                                            </option>

                                            <option value="10000-30000"
                                                {{ request('mileage') == '10000-30000' ? 'selected' : '' }}>
                                                10,000 - 30,000
                                            </option>

                                            <option value="30000-50000"
                                                {{ request('mileage') == '30000-50000' ? 'selected' : '' }}>
                                                30,000 - 50,000
                                            </option>

                                            <option value="50000-100000"
                                                {{ request('mileage') == '50000-100000' ? 'selected' : '' }}>
                                                50,000 - 100,000
                                            </option>

                                            <option value="100000-9999999"
                                                {{ request('mileage') == '100000-9999999' ? 'selected' : '' }}>
                                                100,000+
                                            </option>
                                        </select>
                                    </li>

                                    {{-- Transmission --}}
                                    <li>
                                        <select name="transmission" onchange="this.form.submit()">
                                            <option value="">All Transmissions</option>

                                            @foreach ($transmissions as $transmission)
                                                <option value="{{ $transmission }}"
                                                    {{ request('transmission') == $transmission ? 'selected' : '' }}>
                                                    {{ $transmission }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Fuel --}}
                                    <li>
                                        <select name="fuel_type" onchange="this.form.submit()">
                                            <option value="">All Fuel Types</option>

                                            @foreach ($fuelTypes as $fuel)
                                                <option value="{{ $fuel }}"
                                                    {{ request('fuel_type') == $fuel ? 'selected' : '' }}>
                                                    {{ $fuel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Condition --}}
                                    <li>
                                        <select name="condition" onchange="this.form.submit()">
                                            <option value="">All Conditions</option>

                                            @foreach ($conditions as $condition)
                                                <option value="{{ $condition }}"
                                                    {{ request('condition') == $condition ? 'selected' : '' }}>
                                                    {{ ucfirst($condition) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Location --}}
                                    <li>
                                        <select name="location" onchange="this.form.submit()">
                                            <option value="">All Locations</option>

                                            @foreach ($locations as $location)
                                                <option value="{{ $location }}"
                                                    {{ request('location') == $location ? 'selected' : '' }}>
                                                    {{ $location }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </li>

                                    {{-- Price --}}
                                    <li>
                                        <select name="price" onchange="this.form.submit()">
                                            <option value="">All Prices</option>

                                            <option value="0-10000" {{ request('price') == '0-10000' ? 'selected' : '' }}>
                                                $0 - $10,000
                                            </option>

                                            <option value="10000-25000"
                                                {{ request('price') == '10000-25000' ? 'selected' : '' }}>
                                                $10,000 - $25,000
                                            </option>

                                            <option value="25000-50000"
                                                {{ request('price') == '25000-50000' ? 'selected' : '' }}>
                                                $25,000 - $50,000
                                            </option>

                                            <option value="50000-100000"
                                                {{ request('price') == '50000-100000' ? 'selected' : '' }}>
                                                $50,000 - $100,000
                                            </option>

                                            <option value="100000-99999999"
                                                {{ request('price') == '100000-99999999' ? 'selected' : '' }}>
                                                $100,000+
                                            </option>
                                        </select>
                                    </li>

                                    {{-- Compare --}}
                                    <li>
                                        <a href="javascript:void(0)" id="compareVehicles">
                                            Compare 0 vehicles
                                        </a>
                                    </li>

                                    {{-- Deselect All --}}
                                    <li>
                                        <a href="javascript:void(0)" id="deselectVehicles">
                                            Deselect all
                                        </a>
                                    </li>

                                    {{-- Reset Filter --}}
                                    <li>
                                        <a href="{{ route('inventory') }}">
                                            Reset Filter
                                        </a>
                                    </li>

                                </ul>

                            </form>

                        </div>

                    </div>
                </div>

                <!-- Product Listing -->
                <div class="row">
                    @forelse($inventories as $inventory)
                        <div class="col-lg-3 col-md-6">
                            <div class="productItemBox mb-4">

                                <a href="{{ route('frontend.inventories.show', $inventory->slug) }}">
                                    <h4>{{ $inventory->name }}</h4>

                                    <div class="proImage">
                                        @php
                                            $primaryImage =
                                                $inventory->images->firstWhere('is_primary', 1) ??
                                                $inventory->images->first();
                                        @endphp

                                        @if ($primaryImage)
                                            <img src="{{ asset('storage/' . $primaryImage->image) }}"
                                                alt="{{ $inventory->name }}" class="">
                                        @else
                                            <img src="{{ asset('frontend/images/no-image.png') }}"
                                                alt="{{ $inventory->name }}" class="">
                                        @endif
                                    </div>

                                    <ul>
                                        <li class="d-flex justify-between">
                                            <strong>Body Style:</strong>
                                            {{ $inventory->body_style ?: 'N/A' }}
                                        </li>

                                        <li class="d-flex justify-between">
                                            <strong>DriveTrain:</strong>
                                            {{ $inventory->drivetrain ?: 'N/A' }}
                                        </li>

                                        <li class="d-flex justify-between">
                                            <strong>Engine:</strong>
                                            {{ $inventory->engine ?: 'N/A' }}
                                        </li>

                                        <li class="d-flex justify-between">
                                            <strong>Transmission:</strong>
                                            {{ $inventory->transmission ?: 'N/A' }}
                                        </li>

                                        <li class="d-flex justify-between">
                                            <strong>Mileage:</strong>
                                            {{ number_format($inventory->mileage) }} Miles
                                        </li>

                                        <li class="d-flex justify-between">
                                            <strong>Price:</strong>
                                            @if ($inventory->sale_price)
                                                <del>${{ number_format($inventory->price, 2) }}</del>
                                                ${{ number_format($inventory->sale_price, 2) }}
                                            @else
                                                ${{ number_format($inventory->price, 2) }}
                                            @endif
                                        </li>
                                    </ul>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="d-flex align-items-center gap-2 fs-6">
                                            <input type="checkbox" class="compare-checkbox" value="{{ $inventory->id }}">
                                            Compare
                                        </label>
                                    </div>

                                </a>

                                {{-- Vehicle Badges --}}
                                {{-- <div class="vehicleBadges mb-2">

                                    @if ($inventory->is_certified)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Certified
                                        </span>
                                    @endif

                                    @if ($inventory->is_carfax_verified)
                                        <span class="badge bg-primary">
                                            <i class="fas fa-shield-alt"></i> CARFAX® Verified
                                        </span>
                                    @endif

                                    @if ($inventory->condition === 'new')
                                        <span class="badge bg-danger">
                                            Brand New
                                        </span>
                                    @endif

                                </div> --}}


                                <div class="d-flex justify-content-between align-items-center">

                                    <div class="d-flex gap-2">

                                        @if (!empty($inventory->video_url))
                                            <a href="{{ $inventory->video_url }}" class="prBtn" target="_blank"
                                                rel="noopener noreferrer">
                                                <i class="fas fa-video"></i> View Video
                                            </a>
                                        @endif

                                    </div>

                                    <a href="{{ route('frontend.inventories.show', $inventory->slug) }}" class="prBtn">
                                        <i class="fas fa-plus-square"></i> View Details
                                    </a>

                                </div>


                                @if ($inventory->condition === 'new' || ($inventory->created_at && $inventory->created_at->gte(now()->subDays(7))))
                                    <span class="badgteIcon">New Arrived</span>
                                @endif

                            </div>
                        </div>

                    @empty

                        <div class="col-12">
                            <div class="alert alert-info">
                                No vehicles available at the moment.
                            </div>
                        </div>
                    @endforelse


                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $inventories->links() }}
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const checkboxes = document.querySelectorAll('.compare-checkbox');
            const compareButton = document.getElementById('compareVehicles');
            const deselectButton = document.getElementById('deselectVehicles');

            function updateCompareCount() {
                const selected = document.querySelectorAll('.compare-checkbox:checked');
                compareButton.textContent = `Compare ${selected.length} vehicles`;

                compareButton.style.pointerEvents = selected.length ? 'auto' : 'none';
                compareButton.style.opacity = selected.length ? '1' : '0.5';
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {

                    const selected = document.querySelectorAll('.compare-checkbox:checked');

                    if (selected.length > 3) {
                        this.checked = false;
                        alert('You can compare maximum 3 vehicles.');
                    }

                    updateCompareCount();
                });
            });

            deselectButton.addEventListener('click', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });

                updateCompareCount();
            });

            compareButton.addEventListener('click', function() {

                const selectedIds = Array.from(
                    document.querySelectorAll('.compare-checkbox:checked')
                ).map(checkbox => checkbox.value);

                if (selectedIds.length < 2) {
                    alert('Please select at least 2 vehicles to compare.');
                    return;
                }

                window.location.href =
                    "{{ route('frontend.inventories.compare') }}" +
                    "?ids=" + selectedIds.join(',');
            });

            updateCompareCount();

        });
    </script>
@endsection
