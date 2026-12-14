<!-- Header Top -->
<div class="header_top">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <ul class="d-flex flex-wrap gap-3 mb-0">


                    @guest
                        <li>
                            <a href="{{ route('login') }}">
                                <i class="fas fa-user"></i> Login
                            </a>
                        </li>

                        @if (Route::has('register'))
                            <li>
                                <a href="{{ route('register') }}">
                                    <i class="fas fa-user-plus"></i> Register
                                </a>
                            </li>
                        @endif
                    @else
                        @can('dashboard.view')
                            <li>
                                <a href="{{ route('dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('account.dashboard') }}">
                                    <i class="fas fa-user-circle"></i> My Account
                                </a>
                            </li>
                        @endcan

                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="border-0 bg-transparent p-0"
                                    style="color:inherit;font:inherit;cursor:pointer;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>

                    @endguest


                    {{-- Search --}}
                    <li>
                        <a href="{{ route('inventory') }}">
                            <i class="fas fa-search"></i> Search
                        </a>
                    </li>

                </ul>
            </div>

            <div class="col-lg-6">
                <ul class="d-flex flex-wrap justify-content-lg-end gap-3 mb-0">

                    {{-- Phone --}}
                    @if (!empty($settings?->site_phone))
                        <li>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->site_phone) }}">
                                <i class="fas fa-phone"></i>
                                {{ $settings->site_phone }}
                            </a>
                        </li>
                    @endif

                    {{-- Address --}}
                    @if (!empty($settings?->site_address))
                        <li>
                            <a href="{{ $settings->google_maps ?: '#' }}">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $settings->site_address }}
                            </a>
                        </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>
</div>


<!-- Sticky Navbar -->
<div class="menubar">
    <nav class="navbar navbar-expand-lg py-0">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">

                @if (!empty($settings?->header_logo))
                    <img src="{{ asset('storage/' . $settings->header_logo) }}"
                        alt="{{ $settings->site_name ?? 'Automotive' }}" class="img-fluid">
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

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">

                    {{-- Home --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    {{-- Inventory --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('inventory*') ? 'active' : '' }}"
                            href="{{ route('inventory') }}">
                            Inventory
                        </a>
                    </li>

                    {{-- Services --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('services*') ? 'active' : '' }}"
                            href="{{ route('services') }}">
                            Services
                        </a>
                    </li>

                    {{-- Team --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('team*') ? 'active' : '' }}"
                            href="{{ route('frontend.team') }}">
                            Our Team
                        </a>
                    </li>

                    {{-- Portfolio --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('portfolio*') ? 'active' : '' }}"
                            href="{{ route('portfolio') }}">
                            Portfolio
                        </a>
                    </li>

                    {{-- Pages Dropdown --}}
                    <li class="nav-item dropdown">

                        @php
                            $pagesActive = Request::is('about*', 'faq*', 'terms-and-conditions*', 'privacy-policy*');
                        @endphp

                        <a class="nav-link dropdown-toggle {{ $pagesActive ? 'active' : '' }}" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">

                            Pages
                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item {{ Request::is('about*') ? 'active' : '' }}"
                                    href="{{ route('about') }}">
                                    About Us
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item {{ Request::is('faq*') ? 'active' : '' }}"
                                    href="{{ route('faq') }}">
                                    FAQ
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item {{ Request::is('terms-and-conditions*') ? 'active' : '' }}"
                                    href="{{ route('terms') }}">
                                    Terms & Conditions
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item {{ Request::is('privacy-policy*') ? 'active' : '' }}"
                                    href="{{ route('privacy-policy') }}">
                                    Privacy Policy
                                </a>
                            </li>

                        </ul>
                    </li>

                    {{-- Blog --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">
                            Blog
                        </a>
                    </li>

                    {{-- Contact --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('contact*') ? 'active' : '' }}"
                            href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                    {{-- Dark / Light Mode --}}
                    <li class="nav-item d-flex align-items-center">
                        <button type="button" class="frontend-theme-toggle" id="frontendThemeToggle"
                            aria-label="Toggle theme" title="Change Theme">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</div>
