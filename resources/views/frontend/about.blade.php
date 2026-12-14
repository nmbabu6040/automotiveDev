@extends('layouts.frontend')

@section('title', 'About Us')
@section('content')
    <!-- page banner part  -->
    <section class="pagebanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>{{ $aboutPage->banner_title ?? 'About us' }}</h4>
                            <p>
                                {{ $aboutPage->banner_description ?? 'Attract, engage and convert more qualified vehicle shoppers' }}
                            </p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>About us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- about content part  -->
    <!-- about content part -->
    <section class="aboutContent">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="aboutDetail" data-aos="fade-right" data-aos-duration="1500">

                        <h4>{{ $aboutPage->mission_title ?? 'OUR MISSION IS SIMPLE' }}</h4>

                        @if ($aboutPage && $aboutPage->mission_content)
                            {!! $aboutPage->mission_content !!}
                        @else
                            <p>
                                <span>C</span>obem ipsum dolor sit amet, consectetuer
                                adipiscing elit. Aenean commodo ligula eget dolor. Aenean
                                massa. Cum sociis natoque penatibus et magnis dis parturient
                                montes, nascetur ridiculus mus.
                            </p>
                        @endif

                        @if ($aboutPage && $aboutPage->mission_image)
                            <img src="{{ asset('storage/' . $aboutPage->mission_image) }}" alt="About Us" class="img-fluid">
                        @endif

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="aboutRang" data-aos="fade-left" data-aos-duration="1500">
                        <h4>WHAT WE SPECIALIZE IN</h4>

                        <ul>
                            @forelse ($specializations as $specialization)
                                <li>
                                    <div class="progressBar" data-width="{{ $specialization->percentage }}"
                                        style="width: {{ $specialization->percentage }}%">
                                        {{ $specialization->title }}
                                    </div>
                                </li>
                            @empty
                                <li>No specialization added yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- why choose part -->
    <section class="whyChoose">
        <div class="container">
            <div class="row">

                {{-- Why Choose Us --}}
                <div class="col-lg-4">
                    <div class="chossPart" data-aos="fade-right" data-aos-duration="1500">
                        <h4>Why Choose us?</h4>

                        <ul>
                            @forelse ($whyChooseUs as $item)
                                <li>
                                    <span><i class="fas fa-caret-right"></i></span>
                                    {{ $item->title }}
                                </li>
                            @empty
                                <li>No information available.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- Testimonials --}}
                <div class="col-lg-3">
                    <div class="testimonial" data-aos="fade-up" data-aos-duration="2000">
                        <h4>Testimonial</h4>

                        <div class="testSliderBox">
                            <div class="testSlider">

                                @forelse ($testimonials as $testimonial)
                                    <div class="sliderItem">
                                        <p>
                                            <span><i class="fas fa-quote-left"></i></span>
                                            {{ $testimonial->message }}
                                            <span><i class="fas fa-quote-right"></i></span>
                                        </p>

                                        <h5>{{ $testimonial->name }}</h5>
                                        @if ($testimonial->designation)
                                            <small>{{ $testimonial->designation }}</small>
                                        @endif
                                    </div>
                                @empty
                                    <div class="sliderItem">
                                        <p>No testimonials available.</p>
                                    </div>
                                @endforelse

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Latest Automotive News --}}
                <div class="col-lg-5">
                    <div class="automotiveNews">
                        <div class="d-flex justify-content-between">
                            <h4>LATEST AUTOMOTIVE NEWS</h4>
                            <div class="latestSliderBtn">
                                <span id="upBtn"><i class="fas fa-caret-up"></i></span>
                                <span id="downBtn"><i class="fas fa-caret-down"></i></span>
                            </div>
                        </div>

                        <div class="letestSliderBox">
                            <div class="letestSlider">

                                @forelse ($blogs as $blog)
                                    <div class="letestItem d-flex gap-2 mb-3">

                                        <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('frontend/images/thumb-img-1.jpg') }}"
                                            alt="{{ $blog->title }}" class="img-fluid" />

                                        <div class="letestNews">
                                            <h5>
                                                <a href="{{ route('blog.details', $blog->slug) }}">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($blog->title), 30) }}
                                                </a>
                                            </h5>

                                            <p class="">
                                                <span>{{ $blog->published_at?->format('F d, Y') }}</span>
                                                <span>/</span>
                                                <span>{{ $blog->approved_comments_count }} Comments</span>
                                            </p>

                                            <p>
                                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 60) }}
                                            </p>
                                        </div>

                                    </div>
                                @empty
                                    <div class="letestItem d-flex gap-2 mb-3">
                                        <p>No latest automotive news available.</p>
                                    </div>
                                @endforelse

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- brand part  -->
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
                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/jquery/jquery-original.svg"
                                            alt="" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg"
                                            alt="JavaScript" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg"
                                            alt="HTML5" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg"
                                            alt="PHP" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg"
                                            alt="MySQL" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/wordpress/wordpress-original.svg"
                                            alt="WordPress" />
                                    </a>
                                </div>
                            </div>

                            <div class="brandItem p-4 text-center">
                                <div class="brandImage">
                                    <a href="">
                                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/wordpress/wordpress-original.svg"
                                            alt="WordPress" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- map part  -->
    <section class="mapPart">
        @if ($settings?->google_maps)
            {!! $settings->google_maps !!}
        @else
            <p>Map is currently unavailable.</p>
        @endif
    </section>
@endsection
