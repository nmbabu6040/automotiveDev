@extends('layouts.frontend')

@section('title', 'Contact')

@section('content')
    <!-- page banner part  -->
    <section class="pagebanner teamBanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Contact</h4>
                            <p>{{ $settings?->site_address ?? 'Contact us for more information.' }}</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li>Contact</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- map part  -->
    <section class="mapSection">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="mapDetail">
                        <h4>Find us on the map</h4>

                        <div>
                            @if ($settings?->google_maps)
                                {!! $settings->google_maps !!}
                            @else
                                <p>Map is currently unavailable.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- contact details  -->
    <section class="contactDetails">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="contactInfo" data-aos="fade-right" data-aos-duration="1500">
                        <div class="contInf mb-4">
                            <h4>Contact Information</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="addressBar">

                                        @if ($settings?->site_address)
                                            <p>
                                                <strong><i class="fas fa-map-marker-alt"></i> Address:</strong>
                                                {{ $settings->site_address }}
                                            </p>
                                        @endif

                                        @if ($settings?->site_phone)
                                            <p>
                                                <strong><i class="fas fa-phone-alt"></i> Phone:</strong>
                                                <a href="tel:{{ $settings->site_phone }}">
                                                    {{ $settings->site_phone }}
                                                </a>
                                            </p>
                                        @endif

                                        @if ($settings?->site_email)
                                            <p>
                                                <strong><i class="far fa-envelope"></i> Email:</strong>
                                                <a href="mailto:{{ $settings->site_email }}">
                                                    {{ $settings->site_email }}
                                                </a>
                                            </p>
                                        @endif

                                        @if ($settings?->site_name)
                                            <p>
                                                <strong><i class="fas fa-globe"></i> Web:</strong>
                                                {{ $settings->site_name }}
                                            </p>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="contInf mb-4">
                            <h4>Business Hours</h4>
                            <div class="row">

                                @forelse($businessHours as $department => $hours)

                                    <div class="col-md-4">
                                        <div class="businessHours">

                                            <h5>{{ $department }}</h5>

                                            <ul>
                                                @foreach ($hours as $hour)
                                                    <li class="d-flex justify-content-between">
                                                        <span>{{ $hour->day }}:</span>

                                                        <span>
                                                            @if ($hour->is_closed)
                                                                Closed
                                                            @else
                                                                {{ $hour->opening_time }}
                                                                -
                                                                {{ $hour->closing_time }}
                                                            @endif
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>

                                        </div>
                                    </div>

                                @empty

                                    <div class="col-12">
                                        <p>Business hours are currently unavailable.</p>
                                    </div>

                                @endforelse

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="contactForm" data-aos="fade-left" data-aos-duration="1500">
                        <h4>Contact Form</h4>

                        @if (session('contact_success'))
                            <div class="alert alert-success">
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('frontend.contact.store') }}" method="POST">
                            @csrf

                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name"
                                class="mb-4" required>

                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Your Email"
                                class="mb-4" required>

                            <input type="text" name="phone" class="mb-4" value="{{ old('phone') }}"
                                placeholder="Your Phone">

                            <input type="text" name="subject" class="mb-4" value="{{ old('subject') }}"
                                placeholder="Subject">

                            <textarea name="message" placeholder="Your Message" class="mb-4" required>{{ old('message') }}</textarea>

                            <button type="submit" class="btn btn-danger">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
