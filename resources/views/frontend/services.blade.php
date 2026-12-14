@extends('layouts.frontend')

@section('title', 'Our Services')
@section('content')
    <!-- page banner part  -->
    <section class="pagebanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>{{ $servicePageSetting?->banner_title ?? 'Service' }}</h4>
                            <p>
                                {{ $servicePageSetting?->banner_subtitle ?? 'There are no traffic jams along the extra mile' }}
                            </p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>Service</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- service content part  -->
    <section class="aboutContent">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="aboutDetail" data-aos="fade-right" data-aos-duration="1500">
                        <h4>
                            {{ $servicePageSetting?->main_heading ?? 'WHAT CAN WE DO FOR YOU?' }}
                        </h4>

                        <p>
                            <span>{{ substr($servicePageSetting?->main_description ?? 'R', 0, 1) }}</span>{{ substr($servicePageSetting?->main_description ?? 'obem ipsum dolor sit amet, consectetuer adipiscing elit.', 1) }}
                        </p>

                        <p>
                            {{ $servicePageSetting?->second_description }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">

                    <div class="aboutRang" data-aos="fade-left" data-aos-duration="1500">

                        <h4>THINGS TO CONSIDER</h4>

                        <ul class="considerPart" id="considerPart">

                            @forelse ($considerations as $consideration)
                                <li class="li">
                                    <i class="fas fa-check text-danger me-1"></i>
                                    {{ $consideration->title }}
                                </li>
                            @empty
                                <li class="li">No considerations available.</li>
                            @endforelse

                        </ul>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- highlight Part  -->
    <section class="highlightPart">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="highlightHead mb-4">
                        <h4>Highlight Your <strong>Featured Services</strong></h4>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($highlights as $highlight)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="highlightItem mb-4 text-center" data-aos="fade-up"
                            data-aos-duration="{{ 1200 + $loop->index * 200 }}">
                            <h5>{{ $highlight->title }}</h5>
                            <span class="icon">
                                <i class="{{ $highlight->icon }}"></i>
                            </span>
                            <p>{{ $highlight->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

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

    <!-- brand part -->
    <section class="brandPart">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="brandSliderBox">

                        <div class="sliderHead d-flex justify-content-between align-items-center">
                            <h4>SOME OF OUR FEATURED BRANDS</h4>
                            <div class="mb-5">
                                <span id="brandBtnprev"><i class="fas fa-caret-left"></i></span>
                                <span id="brandBtnnext"><i class="fas fa-caret-right"></i></span>
                            </div>
                        </div>

                        <div class="brandSlider">

                            @forelse ($brands as $brand)
                                <div class="brandItem p-4 text-center">
                                    <div class="brandImage">

                                        @if ($brand->website_url)
                                            <a href="{{ $brand->website_url }}" target="_blank" rel="noopener noreferrer">
                                            @else
                                                <a href="javascript:void(0)">
                                        @endif

                                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}">

                                        </a>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center">No featured brands available.</p>
                            @endforelse

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
