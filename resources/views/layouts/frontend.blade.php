<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Automotive website template" />

    {{-- Website Title --}}
    <title>{{ $settings->site_title ?? 'Automotive' }}</title>

    {{-- Website Favicon --}}
    @if (!empty($settings?->site_favicon))
        <link rel="icon" href="{{ asset('storage/' . $settings->site_favicon) }}" type="image/png">
    @endif


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet" />

    <!-- aos animation  -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" rel="stylesheet" />

    {{-- venobox slider  --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/venobox/2.1.8/venobox.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&family=Yellowtail&display=swap"
        rel="stylesheet" />


    <!-- Slick Slider CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}" />

    <style>
        /* Frontend Theme Variables */
        body {
            transition: background-color .3s ease, color .3s ease;
        }

        body[data-frontend-theme="dark"] {
            background-color: #111827;
            color: #e5e7eb;
        }

        body[data-frontend-theme="dark"] main,
        body[data-frontend-theme="dark"] section {
            background-color: transparent;
        }

        body[data-frontend-theme="dark"] h1,
        body[data-frontend-theme="dark"] h2,
        body[data-frontend-theme="dark"] h3,
        body[data-frontend-theme="dark"] h4,
        body[data-frontend-theme="dark"] h5,
        body[data-frontend-theme="dark"] h6,
        body[data-frontend-theme="dark"] p,
        body[data-frontend-theme="dark"] li,
        body[data-frontend-theme="dark"] label {
            color: #e5e7eb;
        }

        body[data-frontend-theme="dark"] .bg-white,
        body[data-frontend-theme="dark"] .card,
        body[data-frontend-theme="dark"] .modal-content,
        body[data-frontend-theme="dark"] .dropdown-menu {
            background-color: #1f2937 !important;
            color: #e5e7eb;
            border-color: #374151;
        }

        body[data-frontend-theme="dark"] input,
        body[data-frontend-theme="dark"] textarea,
        body[data-frontend-theme="dark"] select {
            background-color: #1f2937;
            color: #e5e7eb;
            border-color: #4b5563;
        }

        body[data-frontend-theme="dark"] input::placeholder,
        body[data-frontend-theme="dark"] textarea::placeholder {
            color: #9ca3af;
        }

        body[data-frontend-theme="dark"] a:not(.btn) {
            color: #93c5fd;
        }

        body[data-frontend-theme="dark"] .table {
            --bs-table-bg: #1f2937;
            --bs-table-color: #e5e7eb;
            --bs-table-border-color: #374151;
        }

        body[data-frontend-theme="dark"] .text-dark {
            color: #e5e7eb !important;
        }

        body[data-frontend-theme="dark"] .bg-light {
            background-color: #1f2937 !important;
        }

        .frontend-theme-toggle {
            width: 38px;
            height: 38px;
            margin: 0 8px;
            padding: 0;
            border: 1px solid #ddd;
            border-radius: 50%;
            background: transparent;
            color: #fff;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .3s ease;
        }

        .frontend-theme-toggle:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
    </style>

    @stack('styles')
</head>

<body data-frontend-theme="light">
    @include('frontend.partials.header')

    <!-- ================= MAIN START ================= -->

    <main class="main">
        @yield('content')
    </main>
    <!-- ================= MAIN END ================= -->

    @include('frontend.partials.footer')

    <!-- top to bottom button -->
    <a href="" class="btn-floating" id="btn-back-to-top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Slick Slider JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    <!-- aos animation  -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>

    {{-- //venobox js  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/venobox/2.1.8/venobox.min.js"></script>

    <script>
        new VenoBox({
            selector: '.venobox',
            numeration: true,
            infinigall: true,
            share: false,
            spinner: 'circle',
            overlayColor: 'rgba(0,0,0,0.9)',
            maxWidth: '90%',
            maxHeight: '90%'
        });
    </script>

    <!-- Isotope Plugin -->
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>


    <script>
        $(window).on("load", function() {
            var $portfolio = $(".portfolioGrid").isotope({
                itemSelector: ".portfolioItem",
                layoutMode: "fitRows",
                percentPosition: true,
                transitionDuration: "0.4s",
            });

            // Filter Portfolio
            $(".portfolioFilterList a").on("click", function(e) {
                e.preventDefault();

                var filterValue = $(this).attr("data-filter");

                $portfolio.isotope({
                    filter: filterValue,
                });

                $(".portfolioFilterList a").removeClass("active");
                $(this).addClass("active");
            });
        });
    </script>

    <script>
        (function() {
            const storageKey = 'frontend_theme';
            const body = document.body;
            const toggle = document.getElementById('frontendThemeToggle');
            const icon = toggle.querySelector('i');

            function applyTheme(theme) {
                body.setAttribute('data-frontend-theme', theme);

                icon.className = theme === 'dark' ?
                    'bi bi-sun-fill' :
                    'bi bi-moon-stars-fill';
            }

            const savedTheme = localStorage.getItem(storageKey) || 'light';

            applyTheme(savedTheme);

            toggle.addEventListener('click', function() {
                const currentTheme = body.getAttribute('data-frontend-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                localStorage.setItem(storageKey, newTheme);
                applyTheme(newTheme);
            });
        })();
    </script>

    <!-- Custom JS -->
    <script src="{{ asset('frontend/js/custom.js') }}"></script>
    <script>
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': window.csrfToken
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
