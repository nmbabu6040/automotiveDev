@extends('layouts.frontend')

@section('title', $inventory->name)

@section('content')

    <!-- Single Inventory Details Page -->
    @php
        use Illuminate\Support\Facades\Storage;

        $primaryImage = $inventory->images->firstWhere('is_primary', 1) ?? $inventory->images->first();

        $galleryImages = $inventory->images;

        $vehiclePrice = $inventory->sale_price > 0 ? $inventory->sale_price : $inventory->price;

        $specificationRows = [
            'Body Style' => data_get($inventory, 'body_style'),
            'Engine' => data_get($inventory, 'engine'),
            'Transmission' => data_get($inventory, 'transmission'),
            'Drivetrain' => data_get($inventory, 'drivetrain'),
            'Exterior' => data_get($inventory, 'exterior_color'),
            'Interior' => data_get($inventory, 'interior_color'),
            'Miles' => $inventory->mileage,
            'Doors' => $inventory->doors,
            'Passengers' => $inventory->passengers,
            'Stock #' => $inventory->stock_number,
            'VIN #' => $inventory->vin_number,
            'Fuel Type' => $inventory->fuel_type,
            'Condition' => $inventory->condition,
            'Owners' => $inventory->owners,
            'Warranty' => $inventory->warranty,
        ];

        $specificationRows = collect($specificationRows)->filter(fn($value) => $value !== null && $value !== '');

        $featuresByCategory = $inventory->features->groupBy('category');
        $technicalGroups = $inventory->specifications->groupBy('group_name');

        $vehicleDescription =
            data_get($inventory, 'description') ??
            (data_get($inventory, 'descriptions') ?? data_get($inventory, 'short_description'));
    @endphp


    <!-- page banner part -->
    <section class="pagebanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>{{ $inventory->name }}</h4>
                            <p>{{ $inventory->short_description }}</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                                <span>/</span>
                            </li>
                            <li>
                                <a href="{{ route('inventory') }}">Inventory</a>
                                <span>/</span>
                            </li>
                            <li>{{ $inventory->name }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="single-product">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="singleProduct">

                        <!-- Product Header -->
                        <div class="singleProductHead d-flex justify-content-between mb-4">
                            <div>
                                <h2>{{ $inventory->name }}</h2>

                                <p>
                                    {{ data_get($inventory, 'short_description') ?? ($vehicleDescription ?? 'Explore the details of this vehicle.') }}
                                </p>

                                {{-- Vehicle Verification Badges --}}
                                <div class="vehicleBadges mt-3">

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

                                </div>
                            </div>

                            <div class="text-end">
                                <h2>
                                    ${{ number_format($vehiclePrice, 2) }}
                                </h2>

                                @if ($inventory->sale_price > 0 && $inventory->sale_price < $inventory->price)
                                    <p>
                                        <del>${{ number_format($inventory->price, 2) }}</del>
                                    </p>
                                @else
                                    <p>Price may exclude taxes and licensing</p>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="productBtnGroup d-flex gap-2 flex-wrap">

                            <a href="{{ $previousInventory ? route('frontend.inventories.show', $previousInventory->slug) : '#' }}"
                                class="{{ !$previousInventory ? 'disabled' : '' }}">
                                <i class="fas fa-chevron-circle-left"></i>
                                Prev Vehicles
                            </a>

                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#vehicleInquiryModal"
                                data-inquiry-type="Request More Information">
                                <i class="fas fa-info-circle"></i>
                                Request more info
                            </a>

                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#vehicleInquiryModal"
                                data-inquiry-type="Schedule Test Drive">
                                <i class="far fa-calendar-alt"></i>
                                Schedule Test Drive
                            </a>

                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#vehicleInquiryModal"
                                data-inquiry-type="Make an Offer">
                                <i class="fas fa-dollar-sign"></i>
                                Make an offer
                            </a>

                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#vehicleInquiryModal"
                                data-inquiry-type="Trade-in Appraisal">
                                <i class="far fa-eye"></i>
                                Trade in Appraisal
                            </a>

                            @if ($inventory->brochure)
                                <a href="{{ Storage::disk('public')->url($inventory->brochure) }}" target="_blank"
                                    download>
                                    <i class="fas fa-file-pdf"></i>
                                    PDF Brochure
                                </a>
                            @endif

                            <a href="javascript:void(0)" onclick="window.print()">
                                <i class="fas fa-print"></i>
                                Print this vehicle
                            </a>

                            <a href="https://mail.google.com/mail/?view=cm&fs=1&su={{ urlencode('Check out this vehicle: ' . $inventory->name) }}&body={{ urlencode(
                                "Hello,\n\nI found this vehicle and thought you might be interested.\n\n" .
                                    'Vehicle: ' .
                                    $inventory->name .
                                    "\n" .
                                    'Year: ' .
                                    $inventory->year .
                                    "\n" .
                                    'Price: ' .
                                    number_format($inventory->sale_price ?: $inventory->price, 2) .
                                    "\n\n" .
                                    'View Vehicle: ' .
                                    url()->current() .
                                    "\n\n" .
                                    'Regards',
                            ) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-share"></i>
                                Email to friend
                            </a>

                            <a href="{{ $nextInventory ? route('frontend.inventories.show', $nextInventory->slug) : '#' }}"
                                class="{{ !$nextInventory ? 'disabled' : '' }}">
                                Next Vehicles
                                <i class="fas fa-chevron-circle-right ms-2"></i>
                            </a>
                        </div>

                        <!-- Gallery & Specification -->
                        <div class="row my-4">

                            <!-- Gallery -->
                            <div class="col-lg-8">
                                <div class="productGallery">

                                    <div class="productMainSlider">

                                        @forelse($galleryImages as $image)
                                            <div>
                                                <img src="{{ Storage::disk('public')->url($image->image) }}"
                                                    alt="{{ $inventory->name }}" class="img-fluid w-100" />
                                            </div>
                                        @empty
                                            <div>
                                                <img src="{{ asset('frontend/images/no-image.png') }}"
                                                    alt="{{ $inventory->name }}" class="img-fluid w-100" />
                                            </div>
                                        @endforelse

                                    </div>

                                    <!-- Thumbnail Slider -->
                                    <div class="productThumbSlider">

                                        @forelse($galleryImages as $image)
                                            <div>
                                                <img src="{{ Storage::disk('public')->url($image->image) }}"
                                                    alt="{{ $inventory->name }}" />
                                            </div>
                                        @empty
                                            <div>
                                                <img src="{{ asset('frontend/images/c-car1.jpg') }}"
                                                    alt="{{ $inventory->name }}" />
                                            </div>
                                        @endforelse

                                    </div>
                                </div>
                            </div>

                            <!-- Vehicle Specification -->
                            <div class="col-lg-4">
                                <div class="productSpecification">

                                    <div class="table-responsive">
                                        <table class="w-100">
                                            <tbody>

                                                @forelse($specificationRows as $label => $value)
                                                    <tr>
                                                        <td class="text-start text-uppercase w-50 fw-bold">
                                                            {{ $label }}:
                                                        </td>

                                                        <td class="text-end w-50">
                                                            {{ $value }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center">
                                                            No specifications available.
                                                        </td>
                                                    </tr>
                                                @endforelse

                                                @if ($inventory->fuel_mileage)
                                                    <tr>
                                                        <td class="text-start text-uppercase w-50 fw-bold">
                                                            Fuel Mileage:
                                                        </td>
                                                        <td class="text-end w-50">
                                                            {{ $inventory->fuel_mileage }}
                                                        </td>
                                                    </tr>
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Fuel Efficiency -->
                                    @if ($inventory->city_mpg || $inventory->highway_mpg)
                                        <div class="vehicle_badge shadow mt-3 text-center">
                                            <h5>Fuel Efficiency Rating</h5>

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div class="mileage">
                                                    <p>City MPG:</p>
                                                    <span>{{ $inventory->city_mpg ?? 'N/A' }}</span>
                                                </div>

                                                <div class="mileage">
                                                    <span>
                                                        <i class="fas fa-fill-drip"></i>
                                                    </span>
                                                </div>

                                                <div class="mileage">
                                                    <p>Highway MPG:</p>
                                                    <span>{{ $inventory->highway_mpg ?? 'N/A' }}</span>
                                                </div>

                                            </div>

                                            <p>
                                                Actual rating will vary with options, driving
                                                conditions, driving habits and vehicle condition.
                                            </p>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                        <!-- Details Tabs -->
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="productDetailsTab">

                                    <ul class="nav nav-tabs border-0" id="myTab" role="tablist">

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                                data-bs-target="#home-tab-pane" type="button" role="tab"
                                                aria-selected="true">
                                                Vehicle Overview
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                                aria-selected="false">
                                                Featured & Option
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                                data-bs-target="#contact-tab-pane" type="button" role="tab"
                                                aria-selected="false">
                                                Technical Specification
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="location-tab" data-bs-toggle="tab"
                                                data-bs-target="#location-tab-pane" type="button" role="tab"
                                                aria-selected="false">
                                                Vehicle Location
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="comments-tab" data-bs-toggle="tab"
                                                data-bs-target="#comments-tab-pane" type="button" role="tab"
                                                aria-selected="false">
                                                Other Comments
                                            </button>
                                        </li>

                                    </ul>

                                    <div class="tab-content" id="myTabContent">

                                        <!-- Overview -->
                                        <div class="tab-pane fade show active py-5" id="home-tab-pane" role="tabpanel"
                                            tabindex="0">

                                            @if ($vehicleDescription)
                                                <div class="vehicleDescription">
                                                    {!! $vehicleDescription !!}
                                                </div>
                                            @else
                                                <p>
                                                    No vehicle overview information available.
                                                </p>
                                            @endif

                                        </div>

                                        <!-- Features -->
                                        <div class="tab-pane fade py-5" id="profile-tab-pane" role="tabpanel"
                                            tabindex="0">

                                            @if ($featuresByCategory->isNotEmpty())

                                                <div class="d-flex justify-content-between flex-wrap gap-3">

                                                    @foreach ($featuresByCategory as $category => $features)
                                                        <ul>
                                                            @if ($category)
                                                                <li class="fw-bold mb-2">
                                                                    {{ $category }}
                                                                </li>
                                                            @endif

                                                            @foreach ($features as $feature)
                                                                <li>
                                                                    <i class="fas fa-check text-danger me-1"></i>
                                                                    {{ $feature->name }}
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endforeach

                                                </div>
                                            @else
                                                <p>No features available for this vehicle.</p>
                                            @endif

                                        </div>

                                        <!-- Technical Specifications -->
                                        <div class="tab-pane fade py-5" id="contact-tab-pane" role="tabpanel"
                                            tabindex="0">

                                            <div class="spechBox">

                                                @forelse($technicalGroups as $groupName => $specifications)
                                                    <div class="mb-5">

                                                        <h4>{{ $groupName }}</h4>

                                                        <ul>
                                                            @foreach ($specifications as $specification)
                                                                <li class="d-flex justify-content-between gap-3">
                                                                    <strong>
                                                                        {{ $specification->specification_name }}
                                                                    </strong>

                                                                    <span>
                                                                        {{ $specification->specification_value }}
                                                                    </span>
                                                                </li>
                                                            @endforeach
                                                        </ul>

                                                    </div>
                                                @empty
                                                    <p>
                                                        No technical specifications available.
                                                    </p>
                                                @endforelse

                                            </div>
                                        </div>

                                        <!-- Location -->
                                        <div class="tab-pane fade py-5" id="location-tab-pane" role="tabpanel"
                                            tabindex="0">

                                            @if ($inventory->map_embed_url)
                                                <iframe src="{{ $inventory->map_embed_url }}" width="100%"
                                                    height="350" style="border: 0" allowfullscreen="" loading="lazy"
                                                    referrerpolicy="strict-origin-when-cross-origin">
                                                </iframe>
                                            @elseif($inventory->location)
                                                <p>
                                                    <i class="fas fa-map-marker-alt me-2"></i>
                                                    {{ $inventory->location }}
                                                </p>
                                            @else
                                                <p>Vehicle location is not available.</p>
                                            @endif

                                        </div>


                                        <!-- Other Comments -->
                                        <div class="tab-pane fade py-4" id="comments-tab-pane" role="tabpanel"
                                            tabindex="0">

                                            @if ($inventory->other_comments)
                                                <div class="vehicleDescription">
                                                    {!! $inventory->other_comments !!}
                                                </div>
                                            @else
                                                <p>No additional comments available.</p>
                                            @endif

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-lg-4">
                                <div class="calculatorPart">

                                    <!-- Social Share -->
                                    <div class="socailSharePart mb-4">
                                        <ul class="d-flex gap-2">

                                            <li>
                                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                                    target="_blank" rel="noopener">
                                                    <i class="fab fa-facebook-f"></i> Share
                                                </a>
                                            </li>

                                            <li>
                                                <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}"
                                                    target="_blank" rel="noopener">
                                                    <i class="fab fa-pinterest-p"></i> Share
                                                </a>
                                            </li>

                                            <li>
                                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($inventory->name) }}"
                                                    target="_blank" rel="noopener">
                                                    <i class="fab fa-twitter"></i> Share
                                                </a>
                                            </li>

                                        </ul>
                                    </div>

                                    <!-- Financing Calculator -->
                                    <div class="caluculatorBox">
                                        <h4>Financing Calculator</h4>

                                        <form id="financeCalculator" onsubmit="calculateVehiclePayment(event)">

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="vehicleCost" class="w-75">
                                                    Cost of Vehicle:
                                                </label>

                                                <input type="number" id="vehicleCost" name="vehicle_cost"
                                                    value="{{ $vehiclePrice }}" min="0" step="0.01"
                                                    class="w-25" required />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="downPayment" class="w-75">
                                                    Down Payment:
                                                </label>

                                                <input type="number" id="downPayment" name="down_payment"
                                                    value="0" min="0" step="0.01" class="w-25"
                                                    required />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="interestRate" class="w-75">
                                                    Annual Interest Rate (%):
                                                </label>

                                                <input type="number" id="interestRate" name="interest_rate"
                                                    value="10" min="0" step="0.01" class="w-25"
                                                    required />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="loanTerm" class="w-75">
                                                    Term of Loan in Years:
                                                </label>

                                                <input type="number" id="loanTerm" name="loan_term" value="5"
                                                    min="1" max="40" class="w-25" required />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="paymentFrequency" class="w-75">
                                                    Frequency of Payments:
                                                </label>

                                                <select name="payment_frequency" id="paymentFrequency" class="w-25">

                                                    <option value="bi-weekly">Bi-weekly</option>
                                                    <option value="weekly">Weekly</option>
                                                    <option value="monthly" selected>Monthly</option>
                                                    <option value="semi-monthly">Semi-monthly</option>

                                                </select>
                                            </div>

                                            <button type="submit" class="btn btn-danger">
                                                Calculate my payment
                                            </button>

                                            <div class="mt-4">
                                                <ul>
                                                    <li class="d-flex justify-content-between">
                                                        <strong>Number of Payments:</strong>
                                                        <span id="numberOfPayments">0</span>
                                                    </li>

                                                    <li class="d-flex justify-content-between">
                                                        <strong>Payment Amount:</strong>
                                                        <span id="paymentAmount">0.00</span>
                                                    </li>
                                                </ul>
                                            </div>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Inquiry Anchor -->
                        <div id="vehicle-inquiry"></div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- slider part  -->
    @if ($recentVehicles->count())
        <section class="sliderVehicle">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="sliderHead" data-aos="fade-right" data-aos-duration="1500">
                            <h3><strong>Recent Vehicles</strong></h3>
                            <p>
                                Browse through the vast selection of vehicles that have
                                recently been added to our inventory.
                            </p>
                            <div class="sliderBtnGroup d-flex gap-2">
                                <span class="sliderBtn" id="productPrev">
                                    <i class="fas fa-caret-left"></i>
                                </span>

                                <span class="sliderBtn" id="productNext">
                                    <i class="fas fa-caret-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="sliderBox" data-aos="fade-left" data-aos-duration="1500">
                            <div class="productSlider">

                                @foreach ($recentVehicles as $recentInventory)
                                    @php
                                        $recentImage =
                                            $recentInventory->images->firstWhere('is_primary', 1) ??
                                            $recentInventory->images->first();

                                        $recentPrice =
                                            $recentInventory->sale_price > 0 &&
                                            $recentInventory->sale_price < $recentInventory->price
                                                ? $recentInventory->sale_price
                                                : $recentInventory->price;
                                    @endphp

                                    <div class="sliderItemBox">
                                        <div class="sliderImage">
                                            @if ($recentImage)
                                                <img src="{{ asset('storage/' . $recentImage->image) }}"
                                                    alt="{{ $recentInventory->name }}" class="img-fluid">
                                            @else
                                                <img src="{{ asset('frontend/images/no-image.png') }}"
                                                    alt="{{ $recentInventory->name }}" class="img-fluid">
                                            @endif

                                            <div class="slideOverlay">
                                                <a
                                                    href="{{ route('frontend.inventories.show', $recentInventory->slug) }}">
                                                    <i class="far fa-plus-square"></i>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="sliderCont text-center">
                                            <h5>{{ $recentInventory->name }}</h5>

                                            <h6>
                                                @if ($recentInventory->condition === 'new')
                                                    Brand New
                                                @else
                                                    @if ($recentInventory->owners)
                                                        {{ $recentInventory->owners }}
                                                        {{ $recentInventory->owners == 1 ? 'Owner' : 'Owners' }},
                                                    @endif

                                                    {{ number_format($recentInventory->mileage) }} miles
                                                @endif
                                            </h6>
                                            <p>
                                                <span>$</span> {{ number_format($recentPrice, 2) }}
                                            </p>
                                        </div>

                                        @if ($recentInventory->created_at && $recentInventory->created_at->gte(now()->subDays(30)))
                                            <div class="badgeSlider">
                                                <span>Just Arrived</span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    <!-- Vehicle Inquiry Modal -->
    <div class="modal fade" id="vehicleInquiryModal" tabindex="-1" aria-labelledby="vehicleInquiryModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content vehicleInquiryModal">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="vehicleInquiryModalLabel">
                            Vehicle Inquiry
                        </h5>
                        <p class="mb-0 text-muted">
                            Send us your request about this vehicle.
                        </p>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="inquiryVehicleInfo mb-4">
                        <h6>{{ $inventory->name }}</h6>
                        <p class="mb-0">
                            Stock Number: {{ $inventory->stock_number }}
                        </p>
                    </div>


                    <form action="{{ route('frontend.inquiries.store') }}" method="POST">

                        @csrf

                        <input type="hidden" name="inventory_id" value="{{ $inventory->id }}">

                        <div class="mb-3">
                            <label class="form-label">Inquiry Type</label>
                            <select name="inquiry_type" id="inquiryType" class="form-select" required>
                                <option value="Request More Information">Request More Information</option>
                                <option value="Schedule Test Drive">Schedule Test Drive</option>
                                <option value="Make an Offer">Make an Offer</option>
                                <option value="Trade-in Appraisal">Trade-in Appraisal</option>
                            </select>
                            @error('inquiry_type')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Enter your name" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="Enter your email" required>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}"
                                    placeholder="Enter your phone number" required>
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Preferred Date</label>
                                <input type="date" name="preferred_date" class="form-control"
                                    value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}">
                                @error('preferred_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Your Message</label>
                                <textarea name="message" rows="4" class="form-control" placeholder="Write your message here...">{{ old('message') }}</textarea>
                                @error('message')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn btn-danger">
                                Submit Request
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>


@endsection
@push('scripts')
    <!-- Financing Calculator Script -->
    <script>
        function calculateVehiclePayment(event) {
            event.preventDefault();

            const vehicleCost = parseFloat(document.getElementById('vehicleCost').value) || 0;
            const downPayment = parseFloat(document.getElementById('downPayment').value) || 0;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            const loanTerm = parseFloat(document.getElementById('loanTerm').value) || 0;
            const frequency = document.getElementById('paymentFrequency').value;

            if (downPayment >= vehicleCost) {
                alert('Down payment must be less than the vehicle cost.');
                return;
            }

            if (vehicleCost <= 0 || loanTerm <= 0) {
                alert('Please enter valid vehicle cost and loan term.');
                return;
            }

            let paymentsPerYear = 12;

            switch (frequency) {
                case 'weekly':
                    paymentsPerYear = 52;
                    break;
                case 'bi-weekly':
                    paymentsPerYear = 26;
                    break;
                case 'semi-monthly':
                    paymentsPerYear = 24;
                    break;
                case 'monthly':
                    paymentsPerYear = 12;
                    break;
            }

            const principal = vehicleCost - downPayment;
            const totalPayments = Math.round(loanTerm * paymentsPerYear);
            const periodicRate = (interestRate / 100) / paymentsPerYear;

            let paymentAmount;

            if (periodicRate === 0) {
                paymentAmount = principal / totalPayments;
            } else {
                paymentAmount = principal *
                    (periodicRate * Math.pow(1 + periodicRate, totalPayments)) /
                    (Math.pow(1 + periodicRate, totalPayments) - 1);
            }

            document.getElementById('numberOfPayments').textContent = totalPayments;

            document.getElementById('paymentAmount').textContent =
                paymentAmount.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const financeForm = document.getElementById('financeCalculator');

            if (financeForm) {
                calculateVehiclePayment({
                    preventDefault: function() {}
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const inquiryModal = document.getElementById('vehicleInquiryModal');

            if (!inquiryModal) return;

            // Inquiry Type Select
            inquiryModal.addEventListener('show.bs.modal', function(event) {

                const button = event.relatedTarget;

                if (button && button.hasAttribute('data-inquiry-type')) {

                    const inquiryType = button.getAttribute('data-inquiry-type');

                    document.getElementById('inquiryType').value = inquiryType;

                    document.getElementById('vehicleInquiryModalLabel').textContent =
                        inquiryType;
                }
            });

            // Validation Error হলে Modal পুনরায় Open
            @if ($errors->any())
                const modal = new bootstrap.Modal(inquiryModal);
                modal.show();
            @endif

        });
    </script>
@endpush
