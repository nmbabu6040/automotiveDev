<!-- footer part start -->
<footer>

    <!-- footer top start -->
    <div class="footerTop">
        <div class="container">
            <div class="row">

                <!-- Newsletter -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="ftAbout">
                        <h4>{{ $settings->footer_newsletter_title ?: 'Newsletter' }}</h4>

                        <p>
                            {{ $settings->footer_newsletter_description ?:
                                'By subscribing to our company newsletter you will always be up-to-date on our latest promotions, deals and vehicle inventory!' }}
                        </p>

                        @if (session('newsletter_success'))
                            <div class="alert alert-success">
                                {{ session('newsletter_success') }}
                            </div>
                        @endif

                        @if ($errors->has('email'))
                            <div class="text-danger mb-2">
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <form action="{{ route('newsletter.subscribe') }}" method="POST">
                            @csrf

                            <div class="d-flex gap-1">
                                <input type="email" name="email" placeholder="Enter Your Email" width="80%"
                                    height="50" value="{{ old('email') }}" required>

                                <button type="submit" width="20%" height="50">
                                    Subscribe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Latest Tweets -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="ftNews">
                        <h4>{{ $settings->footer_tweet_title ?: 'Latest Tweets' }}</h4>

                        @if ($settings->footer_tweet_one)
                            <div class="d-flex gap-2 mb-3">
                                <span><i class="fab fa-twitter"></i></span>
                                <p>
                                    {{ $settings->footer_tweet_one }}

                                    @if ($settings->twitter_url)
                                        <a href="{{ $settings->twitter_url }}" target="_blank"
                                            rel="noopener noreferrer">Visit us</a>
                                    @endif
                                </p>
                            </div>
                        @endif

                        @if ($settings->footer_tweet_two)
                            <div class="d-flex gap-2">
                                <span><i class="fab fa-twitter"></i></span>
                                <p>
                                    {{ $settings->footer_tweet_two }}

                                    @if ($settings->twitter_url)
                                        <a href="{{ $settings->twitter_url }}" target="_blank"
                                            rel="noopener noreferrer">Follow us</a>
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Contact Us -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="ftContact">
                        <h4>Contact us</h4>

                        @if (!empty($settings->site_address))
                            <p>
                                <strong>
                                    <i class="fas fa-map-marker-alt"></i> Address:
                                </strong>
                                {{ $settings->site_address }}
                            </p>
                        @endif

                        @if (!empty($settings->site_phone))
                            <p>
                                <strong>
                                    <i class="fas fa-phone"></i> Phone:
                                </strong>
                                <a href="tel:{{ $settings->site_phone }}">
                                    {{ $settings->site_phone }}
                                </a>
                            </p>
                        @endif

                        @if (!empty($settings->site_email))
                            <p>
                                <strong>
                                    <i class="fas fa-envelope"></i> Email:
                                </strong>
                                <a href="mailto:{{ $settings->site_email }}">
                                    {{ $settings->site_email }}
                                </a>
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- footer bottom -->
    <div class="ftBottom">
        <div class="container">
            <div class="row align-items-center">

                <!-- Footer Logo -->
                <div class="col-lg-4">
                    <div class="ftLogo">
                        <a class="navbar-brand" href="{{ route('home') }}">

                            @if (!empty($settings->footer_logo))
                                <img src="{{ asset('storage/' . $settings->footer_logo) }}"
                                    alt="{{ $settings->site_name ?? 'Automotive Template' }}" class="img-fluid">
                            @else
                                {{-- <span class="logo">
                                    <span class="primary_text">Automotive</span>
                                    <span class="secondary_text">Template</span>
                                </span> --}}
                                <a href="{{ route('home') }}" class="brand-logo">
                                    AUTO<span>MOTIVE.</span>
                                </a>
                            @endif

                        </a>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="col-lg-8">
                    <div class="socailGroup">
                        <ul class="d-flex justify-content-end gap-2">

                            @if (!empty($settings->facebook_url))
                                <li>
                                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                            @endif

                            @if (!empty($settings->twitter_url))
                                <li>
                                    <a href="{{ $settings->twitter_url }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>
                            @endif

                            @if (!empty($settings->youtube_url))
                                <li>
                                    <a href="{{ $settings->youtube_url }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            @endif

                            @if (!empty($settings->instagram_url))
                                <li>
                                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                            @endif

                            @if (!empty($settings->linkedin_url))
                                <li>
                                    <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </div>
                </div>

                <!-- Copyright and Navigation -->
                <div class="col-lg-12">
                    <div class="copyPart mt-4 d-flex justify-content-between">

                        <p>
                            {{ $settings->copyright_text ??
                                'Copyright © ' . date('Y') . ' ' . ($settings->site_name ?? 'Automotive Template') . '. All rights reserved.' }}
                        </p>

                        <ul class="d-flex justify-content-end gap-3">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About us</a></li>

                            <li>
                                <a href="{{ Route::has('service') ? route('service') : route('services') }}">
                                    Service
                                </a>
                            </li>

                            <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                            <li><a href="{{ route('blog') }}">Blog</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li><a href="{{ route('privacy-policy') }}">Privacy policy</a></li>
                            <li><a href="{{ route('terms') }}">Terms & Condition</a></li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </div>

</footer>
<!-- footer part end -->
