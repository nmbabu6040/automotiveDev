@extends('layouts.frontend')

@section('content')
    <!-- Hero Section -->
    <section class="heropart">
        <div id="rev_slider" class="hero-slider">

            @foreach ($slides as $key => $slide)
                <div class="hero-slide {{ $key == 0 ? 'active' : '' }}"
                    style="background-image: url('{{ asset('storage/' . $slide->image) }}')">

                    <div class="hero-content hero-{{ $slide->position }}">

                        @if ($slide->heading)
                            <h2>{{ $slide->heading }}</h2>
                        @endif

                        @if ($slide->subheading)
                            <h3>{{ $slide->subheading }}</h3>
                        @endif

                        @if ($slide->description)
                            <p>{{ $slide->description }}</p>
                        @endif

                        @if ($slide->bottom_text)
                            <h4>{{ $slide->bottom_text }}</h4>
                        @endif

                        @if ($slide->button_text && $slide->button_url)
                            <a href="{{ $slide->button_url }}" class="hero-btn">
                                {{ $slide->button_text }}
                            </a>
                        @endif

                    </div>

                </div>
            @endforeach

            <button class="hero-arrow prev" type="button">&#10094;</button>
            <button class="hero-arrow next" type="button">&#10095;</button>

            <div class="hero-dots"></div>

        </div>
    </section>

    {{-- //test drive cta part  --}}
    @if ($testDriveCta)
        <section class="testdrive my-0">
            <div class="container">
                <div class="testdriveCont d-flex justify-content-between align-items-center" data-aos="fade-up"
                    data-aos-duration="1500">

                    <h4>
                        {{ $testDriveCta->heading }}
                        @if ($testDriveCta->highlight_text)
                            <span>{{ $testDriveCta->highlight_text }}</span>
                        @endif
                    </h4>

                    @if ($testDriveCta->button_url)
                        <a href="{{ $testDriveCta->button_url }}" class="testBtn">
                            {{ $testDriveCta->button_text }}
                        </a>
                    @endif

                </div>
            </div>
        </section>
    @endif

    <!-- featured part  -->
    @if ($featuredItems->isNotEmpty())
        <section class="featured">
            <div class="container">
                <div class="featuredSlider">
                    @foreach ($featuredItems as $item)
                        @php
                            $inventoryUrl =
                                $item->filter_type && $item->filter_value
                                    ? route('inventory', [
                                        $item->filter_type => $item->filter_value,
                                    ])
                                    : ($item->link_url ?:
                                    route('inventory'));

                            $detailUrl = $item->detail_url ?: $inventoryUrl;
                        @endphp
                        <div class="featuredSlide px-2">
                            <div class="featuerdBox mb-4">
                                <div class="featuerdItem">
                                    <div class="face front">
                                        @if ($item->image)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->heading }}">
                                        @endif
                                    </div>

                                    <div class="face back">
                                        <h4>{{ $item->back_title }}</h4>
                                        <ul>
                                            <li>
                                                <a href="{{ $inventoryUrl }}">
                                                    <i class="fa-solid fa-link"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ $detailUrl }}">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="featuredCont">
                                    <h4>
                                        <a href="{{ $inventoryUrl }}">
                                            {{ $item->heading }}
                                        </a>
                                    </h4>
                                    <p>{{ $item->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- service part -->
    <section class="service">
        <div class="overlay">
            <div class="container">
                <div class="row">
                    @foreach ($homeServices as $service)
                        <div class="col-lg-3 col-md-3 mb-4 p-0">

                            <div class="serviceBox p-3 text-center"
                                data-aos="{{ $loop->index < 2 ? 'fade-right' : 'fade-left' }}"
                                data-aos-duration="{{ in_array($loop->index, [0, 3]) ? '2000' : '1500' }}">

                                <span class="icon">
                                    <i class="{{ $service->icon }}"></i>
                                </span>

                                <h4>{{ $service->title }}</h4>

                                <p>{{ $service->description }}</p>

                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    <!-- inventory part -->
    <section class="inventory">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 p-0">

                    @if ($homepageInventorySection)
                        @if ($homepageInventorySection->status)
                            <div class="inventoryCont p-4 mb-4" data-aos="fade-right" data-aos-duration="1500">

                                <h3>
                                    <strong>{{ $homepageInventorySection->heading }}</strong>
                                    {{ $homepageInventorySection->sub_heading }}
                                </h3>

                                <p>
                                    {{ $homepageInventorySection->description_one }}

                                    @if ($homepageInventorySection->highlight_one)
                                        <span>{{ $homepageInventorySection->highlight_one }}</span>
                                    @endif
                                </p>

                                <p>
                                    {{ $homepageInventorySection->description_two }}

                                    @if ($homepageInventorySection->highlight_two)
                                        <span>{{ $homepageInventorySection->highlight_two }}</span>
                                    @endif
                                </p>

                            </div>
                        @endif
                    @endif

                </div>

                <div class="col-lg-6 p-0">

                    <div class="inventoryForm" data-aos="fade-left" data-aos-duration="1500">

                        <form action="{{ route('inventory') }}" method="GET">
                            <div class="row">

                                <!-- Year Range -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <div class="d-flex justify-content-between align-items-center gap-2">

                                            <select name="min_year" class="form-select">
                                                <option value="">Min Year</option>
                                                @foreach ($inventoryYears as $year)
                                                    <option value="{{ $year }}"
                                                        {{ request('min_year') == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="to"><span>to</span></div>

                                            <select name="max_year" class="form-select">
                                                <option value="">Max Year</option>
                                                @foreach ($inventoryYears as $year)
                                                    <option value="{{ $year }}"
                                                        {{ request('max_year') == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>

                                <!-- Price Range -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <div class="d-flex justify-content-between align-items-center gap-2">

                                            <select name="min_price" class="form-select">
                                                <option value="">Min Price</option>
                                                @foreach ([5000, 10000, 15000, 20000, 30000, 50000] as $price)
                                                    <option value="{{ $price }}"
                                                        {{ request('min_price') == $price ? 'selected' : '' }}>
                                                        ${{ number_format($price) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="to"><span>to</span></div>

                                            <select name="max_price" class="form-select">
                                                <option value="">Max Price</option>
                                                @foreach ([10000, 15000, 20000, 30000, 50000, 100000] as $price)
                                                    <option value="{{ $price }}"
                                                        {{ request('max_price') == $price ? 'selected' : '' }}>
                                                        ${{ number_format($price) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>

                                <!-- Body Style -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <select name="body_style" class="form-select">
                                            <option value="">Body Style</option>
                                            @foreach ($bodyStyles as $bodyStyle)
                                                <option value="{{ $bodyStyle }}"
                                                    {{ request('body_style') == $bodyStyle ? 'selected' : '' }}>
                                                    {{ ucfirst($bodyStyle) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Mileage Range -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <div class="d-flex justify-content-between align-items-center gap-2">

                                            <select name="min_mileage" class="form-select">
                                                <option value="">Min Mileage</option>
                                                @foreach ([0, 10000, 20000, 30000, 50000] as $mileage)
                                                    <option value="{{ $mileage }}"
                                                        {{ request('min_mileage') == $mileage && request()->filled('min_mileage') ? 'selected' : '' }}>
                                                        {{ number_format($mileage) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="to"><span>to</span></div>

                                            <select name="max_mileage" class="form-select">
                                                <option value="">Max Mileage</option>
                                                @foreach ([20000, 30000, 50000, 75000, 100000, 150000] as $mileage)
                                                    <option value="{{ $mileage }}"
                                                        {{ request('max_mileage') == $mileage ? 'selected' : '' }}>
                                                        {{ number_format($mileage) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>

                                <!-- Model -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <select name="model" class="form-select">
                                            <option value="">Model</option>
                                            @foreach ($inventoryModels as $model)
                                                <option value="{{ $model }}"
                                                    {{ request('model') == $model ? 'selected' : '' }}>
                                                    {{ $model }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Transmission -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <select name="transmission" class="form-select">
                                            <option value="">Transmission</option>
                                            @foreach ($transmissions as $transmission)
                                                <option value="{{ $transmission }}"
                                                    {{ request('transmission') == $transmission ? 'selected' : '' }}>
                                                    {{ ucfirst($transmission) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Make -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <select name="make" class="form-select">
                                            <option value="">Make</option>
                                            @foreach ($inventoryMakes as $make)
                                                <option value="{{ $make }}"
                                                    {{ request('make') == $make ? 'selected' : '' }}>
                                                    {{ $make }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Keyword -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Refine with Keyword" value="{{ request('search') }}">
                                    </div>
                                </div>

                                <!-- Certification Filters -->
                                <div class="col-md-4">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="is_certified" value="1" id="is_certified"
                                            {{ request()->boolean('is_certified') ? 'checked' : '' }}>
                                        <label for="is_certified">Certified</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="is_carfax_verified" value="1"
                                            id="is_carfax_verified"
                                            {{ request()->boolean('is_carfax_verified') ? 'checked' : '' }}>
                                        <label for="is_carfax_verified">CARFAX® Verified</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="brand_new" value="1" id="brand_new"
                                            {{ request()->boolean('brand_new') ? 'checked' : '' }}>
                                        <label for="brand_new">Brand New</label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-danger w-100">
                                        Find Cars
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- recent vehicles slider part  -->
    @if ($recentInventories->count())
        <!-- Recent Vehicles -->
        <section class="sliderVehicle">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="sliderHead" data-aos="fade-right" data-aos-duration="1500">
                            <h3><strong>Recent Vehicles</strong></h3>
                            <p>
                                Browse through the vast selection of vehicles that have recently been added to our
                                inventory.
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

                                @foreach ($recentInventories as $recentInventory)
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

    <!-- map part -->
    @if ($googleMaps && $googleMaps->google_maps)
        <section class="mapPart">
            {!! $googleMaps->google_maps !!}
        </section>
    @endif


    <!-- counter part -->
    <section class="counterPart">
        <div class="counterOverlay">
            <div class="container">
                <div class="row">

                    @foreach ($counters as $counter)
                        <div class="col-lg-3 col-md-3">

                            <div class="counterBox text-center mb-3" data-aos="fade-up"
                                data-aos-duration="{{ 1500 + $loop->index * 200 }}">

                                <span>
                                    <i class="{{ $counter->icon }}"></i>
                                </span>

                                <h3>
                                    @if ($counter->prefix)
                                        {{ $counter->prefix }}
                                    @endif

                                    <span class="counter" data-target="{{ $counter->target_value }}">0</span>

                                    @if ($counter->suffix)
                                        {{ $counter->suffix }}
                                    @endif
                                </h3>

                                <p>{{ $counter->title }}</p>

                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>


@endsection
