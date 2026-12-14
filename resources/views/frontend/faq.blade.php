@extends('layouts.frontend')

@section('title', 'Frequently Asked Questions')
@section('content')
    <!-- page banner part  -->
    <section class="pagebanner faqBanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>FAQ</h4>
                            <p>Frequently Asked Questions</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>FAQ</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blogList">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="leftSide">
                        <!-- recent post  -->
                        <div class="recentPost mb-4" data-aos="fade-right" data-aos-duration="1500">
                            <h4>Recent post</h4>

                            @forelse ($recentPosts as $post)
                                <div class="postList d-flex gap-2 mb-3">
                                    <div class="postImg">
                                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('frontend/images/no-image.png') }}"
                                            alt="{{ $post->title }}" class="img-fluid" />
                                    </div>

                                    <div class="postCont">
                                        <h5>
                                            <a href="{{ route('blog.details', $post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h5>

                                        <p>
                                            {{ Str::limit(strip_tags($post->content), 65) }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p>No recent posts available.</p>
                            @endforelse
                        </div>

                        <div class="serchPart mb-4" data-aos="fade-right" data-aos-duration="1700">
                            <h4>Search</h4>

                            <form action="{{ route('faq') }}" method="GET">
                                <input type="search" name="search" value="{{ $search ?? '' }}"
                                    placeholder="Search for questions..." class="border" />

                                <button type="submit" class="btn btn-danger">Search</button>

                                @if (!empty($search))
                                    <a href="{{ route('faq') }}" class="btn btn-secondary mt-2">
                                        Clear Search
                                    </a>
                                @endif
                            </form>
                        </div>

                        <!-- testimonial part  -->
                        <div class="testimonial mb-4" data-aos="fade-up" data-aos-duration="2000">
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
                </div>
                <div class="col-lg-8">
                    <div class="faqPartBox">
                        <!-- FAQ Filter -->
                        <div class="row">
                            <div class="col-12">
                                @if (!empty($search))
                                    <div class="alert alert-info mb-3">
                                        Search results for: <strong>{{ $search }}</strong>
                                        <span class="ms-2">({{ $faqs->count() }} found)</span>
                                    </div>
                                @endif

                                <div class="faqFilter">
                                    <h5>Sort FAQ By:</h5>

                                    <ul class="faqFilterList">
                                        <li>
                                            <a href="#" class="active" data-filter="*">All</a>
                                        </li>

                                        @foreach ($faqCategories as $category)
                                            <li>
                                                <a href="#" data-filter=".faq-category-{{ $category->id }}">
                                                    {{ $category->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Items -->
                        <div class="row faqGrid">

                            @forelse ($faqs as $faq)
                                <div class="col-12 faqItem faq-category-{{ $faq->faq_category_id }}">
                                    <div class="faqBox">

                                        <button class="faqQuestion" type="button">
                                            <span>{{ $faq->question }}</span>
                                            <i class="fas fa-plus"></i>
                                        </button>

                                        <div class="faqAnswer">
                                            {!! $faq->answer !!}
                                        </div>

                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p>No FAQs available at the moment.</p>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(window).on('load', function() {

            // Isotope initialization
            var $faqGrid = $('.faqGrid').isotope({
                itemSelector: '.faqItem',
                layoutMode: 'fitRows',
                percentPosition: true,
                transitionDuration: '0.4s',
            });

            // Category filter
            $('.faqFilterList a').on('click', function(e) {
                e.preventDefault();

                var filterValue = $(this).attr('data-filter');

                $('.faqFilterList a').removeClass('active');
                $(this).addClass('active');

                // Close all open accordions before filtering
                $('.faqBox.active').removeClass('active')
                    .find('.faqAnswer').stop(true, true).slideUp(200);

                $faqGrid.isotope({
                    filter: filterValue
                });
            });

            // Accordion
            $(document).on('click', '.faqQuestion', function() {

                var $currentBox = $(this).closest('.faqBox');
                var $currentAnswer = $currentBox.find('.faqAnswer');

                var isOpen = $currentBox.hasClass('active');

                // Close other accordions
                $('.faqBox.active').not($currentBox)
                    .removeClass('active')
                    .find('.faqAnswer')
                    .stop(true, true)
                    .slideUp(300, function() {
                        $faqGrid.isotope('layout');
                    });

                if (!isOpen) {

                    $currentBox.addClass('active');

                    $currentAnswer.stop(true, true).slideDown(300, function() {
                        $faqGrid.isotope('layout');
                    });

                } else {

                    $currentBox.removeClass('active');

                    $currentAnswer.stop(true, true).slideUp(300, function() {
                        $faqGrid.isotope('layout');
                    });

                }

            });

        });
    </script>
@endpush
