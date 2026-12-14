@extends('layouts.frontend')

@section('title', 'Our Team')
@section('content')

    <!-- page banner part -->
    <section class="pagebanner teamBanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Our Team</h4>
                            <p>
                                Customer service is not a department, it's everyone's job.
                            </p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li>
                                <a href="{{ route('home') }}">Home</a> <span>/</span>
                            </li>
                            <li>Our Team</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- management part -->
    <section class="managementPart">
        <div class="container">

            <div class="row">
                <div class="col-12">
                    <div class="managementHead">
                        <h4>MEET THE MANAGEMENT</h4>
                    </div>
                </div>
            </div>

            <div class="managementSliderWrapper position-relative">
                <div class="row">
                    <div class="managementSlider">

                        @foreach ($managementTeam as $member)
                            <div class="col-lg-4">
                                @include('frontend.team._member', ['member' => $member])
                            </div>
                        @endforeach
                    </div>


                </div>

                <button type="button" id="managementTeamPrev" class="teamSliderArrow teamPrev">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <button type="button" id="managementTeamNext" class="teamSliderArrow teamNext">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="managementHead">
                        <h4>MEET OUR SALES TEAM</h4>
                    </div>
                </div>
            </div>
            <div class="salesSliderWrapper position-relative">
                <div class="row ">

                    <div class="salesSlider">
                        @foreach ($salesTeam as $member)
                            <div class="col-lg-3">
                                @include('frontend.team._member', ['member' => $member])
                            </div>
                        @endforeach
                    </div>


                </div>

                <button type="button" id="salesTeamPrev" class="teamSliderArrow teamPrev">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <button type="button" id="salesTeamNext" class="teamSliderArrow teamNext">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

        </div>
    </section>


    <!-- our team inventory -->
    <section class="teamInventory">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 p-0">

                    <div class="teamInventoryHead mb-4">
                        <h4><strong>SEARCH</strong> OUR INVENTORY</h4>
                    </div>

                    <div class="inventoryForm" data-aos="fade-up" data-aos-duration="1500">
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
                                <div class="col-md-3 col-6">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="is_certified" value="1" id="is_certified"
                                            {{ request()->boolean('is_certified') ? 'checked' : '' }}>
                                        <label for="is_certified">Certified</label>
                                    </div>
                                </div>

                                <div class="col-md-3 col-6">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="is_carfax_verified" value="1"
                                            id="is_carfax_verified"
                                            {{ request()->boolean('is_carfax_verified') ? 'checked' : '' }}>
                                        <label for="is_carfax_verified">CARFAX® Verified</label>
                                    </div>
                                </div>

                                <div class="col-md-3 col-6">
                                    <div class="form-group d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" name="brand_new" value="1" id="brand_new"
                                            {{ request()->boolean('brand_new') ? 'checked' : '' }}>
                                        <label for="brand_new">Brand New</label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-3 col-12">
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

    <!-- map part -->
    @if ($googleMaps && $googleMaps->google_maps)
        <section class="mapPart">
            {!! $googleMaps->google_maps !!}
        </section>
    @endif

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            // Management Team Slider
            $('.managementSlider').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: {{ $managementTeam->count() > 3 ? 'true' : 'false' }},
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: true,
                dots: false,
                prevArrow: $('#managementTeamPrev'),
                nextArrow: $('#managementTeamNext'),
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });

            // Sales Team Slider
            $('.salesSlider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                infinite: {{ $salesTeam->count() > 4 ? 'true' : 'false' }},
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: true,
                dots: false,
                prevArrow: $('#salesTeamPrev'),
                nextArrow: $('#salesTeamNext'),
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });

        });

        $(window).on('load', function() {
            if (typeof AOS !== 'undefined') {
                AOS.refreshHard();
            }
        });
    </script>
@endpush
