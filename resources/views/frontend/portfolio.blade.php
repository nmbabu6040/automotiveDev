@extends('layouts.frontend')
@section('title', 'Portfolio')

@section('content')
    <!-- page banner part  -->
    <section class="pagebanner portBanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Our Portfolio</h4>
                            <p>Exceptional images deserve an exceptional presentation.</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>Our Portfolio</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- portfolio part -->
    <section class="portfolioSection">
        <div class="container">

            <!-- Portfolio Filters -->
            <div class="portfolioFilter">
                <h5>Sort Portfolio By:</h5>

                <ul class="portfolioFilterList">
                    <li>
                        <a href="#" class="active" data-filter="*">All</a>
                    </li>

                    @php
                        $categories = $portfolios->pluck('category')->unique()->values();
                    @endphp

                    @foreach ($categories as $category)
                        <li>
                            <a href="#" data-filter=".{{ $category }}">
                                {{ ucwords(str_replace('-', ' ', $category)) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Portfolio Items -->
            <div class="portfolioGrid">

                @forelse ($portfolios as $portfolio)
                    <div class="portfolioItem {{ $portfolio->category }}">

                        <div class="portfolioThumb">

                            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">

                            <div class="portfolioOverlay">

                                <a class="portfolioZoom venobox" href="{{ asset('storage/' . $portfolio->image) }}"
                                    data-gall="portfolioGallery" data-maxwidth="100%" data-title="{{ $portfolio->title }}">
                                    +
                                </a>

                                <a href="{{ asset('storage/' . $portfolio->image) }}" class="portfolioZoom venobox"
                                    data-gall="portfolioGallery" data-maxwidth="100%" data-title="{{ $portfolio->title }}">
                                    <i class="fas fa-eye"></i>
                                </a>

                            </div>
                        </div>

                        <div class="portfolioInfo">
                            <h4>{{ $portfolio->title }}</h4>
                            <span>{{ ucwords(str_replace('-', ' ', $portfolio->category)) }}</span>
                        </div>

                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>No Portfolio Available</h4>
                    </div>
                @endforelse

            </div>

        </div>
    </section>
@endsection
