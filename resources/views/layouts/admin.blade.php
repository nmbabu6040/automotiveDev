<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Automotive | Admin Dashboard</title>

    {{-- site icon --}}
    @if (isset($settings) && $settings->site_favicon)
        <link rel="icon" href="{{ asset('storage/' . $settings->site_favicon) }}" type="image/png">
    @endif

    <script>
        (function() {
            const theme = localStorage.getItem('backend_theme') || 'light';
            document.documentElement.setAttribute('data-admin-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" rel="stylesheet" />

    {{-- summernote   --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.css" rel="stylesheet">

    <style>
        /* =================================
        ADMIN DARK / LIGHT THEME
        ================================= */

        :root {
            --admin-bg: #f5f7fb;
            --admin-card: #ffffff;
            --admin-text: #263248;
            --admin-muted: #778399;
            --admin-border: #edf0f5;
            --admin-input: #ffffff;
        }

        html[data-admin-theme="dark"] {
            --admin-bg: #111827;
            --admin-card: #1f2937;
            --admin-text: #e5e7eb;
            --admin-muted: #9ca3af;
            --admin-border: #374151;
            --admin-input: #273449;
        }

        body {
            background: var(--admin-bg) !important;
            color: var(--admin-text);
            transition: background .3s ease, color .3s ease;
        }

        .main-content {
            background: var(--admin-bg);
            color: var(--admin-text);
        }

        .topbar,
        .stat-card,
        .content-card,
        .card,
        .modal-content,
        .dropdown-menu {
            background: var(--admin-card);
            color: var(--admin-text);
            border-color: var(--admin-border);
        }

        html[data-admin-theme="dark"] .text-dark {
            color: var(--admin-text) !important;
        }

        html[data-admin-theme="dark"] .text-muted {
            color: var(--admin-muted) !important;
        }

        html[data-admin-theme="dark"] .bg-white,
        html[data-admin-theme="dark"] .bg-light {
            background: var(--admin-card) !important;
            color: var(--admin-text) !important;
        }

        html[data-admin-theme="dark"] .border,
        html[data-admin-theme="dark"] .border-bottom,
        html[data-admin-theme="dark"] .border-top {
            border-color: var(--admin-border) !important;
        }

        /* Headings and text */
        html[data-admin-theme="dark"] h1,
        html[data-admin-theme="dark"] h2,
        html[data-admin-theme="dark"] h3,
        html[data-admin-theme="dark"] h4,
        html[data-admin-theme="dark"] h5,
        html[data-admin-theme="dark"] h6,
        html[data-admin-theme="dark"] p,
        html[data-admin-theme="dark"] label,
        html[data-admin-theme="dark"] span {
            color: inherit;
        }

        /* Form controls */
        html[data-admin-theme="dark"] .form-control,
        html[data-admin-theme="dark"] .form-select,
        html[data-admin-theme="dark"] textarea,
        html[data-admin-theme="dark"] input:not([type="checkbox"]):not([type="radio"]) {
            background-color: var(--admin-input);
            color: var(--admin-text);
            border-color: var(--admin-border);
        }

        html[data-admin-theme="dark"] .form-control::placeholder {
            color: var(--admin-muted);
        }

        html[data-admin-theme="dark"] .form-control:focus,
        html[data-admin-theme="dark"] .form-select:focus {
            background-color: var(--admin-input);
            color: var(--admin-text);
        }

        /* Tables */
        html[data-admin-theme="dark"] .table {
            --bs-table-bg: var(--admin-card);
            --bs-table-color: var(--admin-text);
            --bs-table-border-color: var(--admin-border);
            --bs-table-striped-bg: #273449;
            --bs-table-hover-bg: #334155;
        }

        html[data-admin-theme="dark"] .table th {
            color: var(--admin-muted);
        }

        /* List groups */
        html[data-admin-theme="dark"] .list-group-item {
            background: var(--admin-card);
            color: var(--admin-text);
            border-color: var(--admin-border);
        }

        /* Summernote */
        html[data-admin-theme="dark"] .note-editor,
        html[data-admin-theme="dark"] .note-toolbar,
        html[data-admin-theme="dark"] .note-statusbar,
        html[data-admin-theme="dark"] .note-dropdown-menu {
            background: var(--admin-card);
            color: var(--admin-text);
            border-color: var(--admin-border);
        }

        html[data-admin-theme="dark"] .note-editable {
            background: var(--admin-input);
            color: var(--admin-text);
        }

        html[data-admin-theme="dark"] .note-btn {
            background: var(--admin-card);
            color: var(--admin-text);
            border-color: var(--admin-border);
        }

        /* Admin Theme Toggle */
        .admin-theme-control {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }

        .admin-theme-toggle {
            width: 42px;
            height: 42px;
            border: 1px solid var(--admin-border);
            border-radius: 10px;
            background: var(--admin-card);
            color: var(--admin-text);
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .3s ease;
        }

        .admin-theme-toggle:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        :root {
            --primary: #2563eb;
            --dark: #172033;
            --sidebar-width: 260px;
            --sidebar-text: #aab5c8;
            --sidebar-muted: #71809a;
        }

        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263248;
            margin: 0;
        }

        /* =========================
            SIDEBAR
            ========================= */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--dark);
            color: #fff;
            padding: 15px 12px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            scrollbar-width: thin;
            scrollbar-color: #45536c var(--dark);
            transition: transform .3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: var(--dark);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #45536c;
            border-radius: 10px;
        }

        /* Brand */

        .sidebar-brand,
        .brand {
            padding: 10px 14px 25px;
            margin-bottom: 8px;
            font-size: 22px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar-brand a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-brand i {
            font-size: 25px;
            color: #3b82f6;
        }

        /* =========================
   COMMON MENU
========================= */

        .sidebar-menu {
            margin-bottom: 7px;
        }

        .sidebar a {
            text-decoration: none;
        }

        .sidebar-link,
        .sidebar-group-toggle,
        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            min-height: 43px;
            padding: 10px 14px;
            margin: 0 0 4px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--sidebar-text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
            transition: all .25s ease;
        }

        .sidebar-link i,
        .sidebar-group-toggle>span>i,
        .sidebar-logout i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
            font-size: 17px;
            line-height: 1;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--primary);
            color: #fff;
        }

        /* =========================
   MENU GROUP
========================= */

        .sidebar-group {
            margin-bottom: 4px;
        }

        /* Group Toggle */

        .sidebar-group-toggle {
            justify-content: space-between;
        }

        .sidebar-group-toggle>span {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-group-toggle .arrow {
            flex: 0 0 auto;
            font-size: 11px;
            transition: transform .25s ease;
        }

        .sidebar-group-toggle:hover,
        .sidebar-group.open>.sidebar-group-toggle {
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        .sidebar-group.open>.sidebar-group-toggle .arrow {
            transform: rotate(180deg);
        }

        /* =========================
   SUBMENU
========================= */

        .sidebar-submenu {
            display: none;
            padding: 5px 0 7px 35px;
        }

        .sidebar-group.open .sidebar-submenu {
            display: block;
        }

        .sidebar-submenu a {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 36px;
            padding: 8px 12px;
            margin-bottom: 2px;
            border-radius: 7px;
            color: #8998b0;
            font-size: 12.5px;
            font-weight: 400;
            line-height: 1.4;
            transition: all .25s ease;
        }

        .sidebar-submenu a::before {
            content: "";
            position: absolute;
            left: -13px;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #64748b;
        }

        .sidebar-submenu a:hover,
        .sidebar-submenu a.active {
            color: #fff;
            background: rgba(37, 99, 235, .20);
        }

        .sidebar-submenu a.active::before {
            background: #3b82f6;
        }

        /* Notification Badge */

        .sidebar-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 6px;
            background: #dc3545;
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            border-radius: 20px;
        }

        /* =========================
   LOGOUT
========================= */

        .sidebar-logout-wrapper {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, .10);
        }

        .sidebar-logout-wrapper form {
            margin: 0;
            padding: 0;
            border: none;
        }

        .sidebar-logout {
            color: #aab5c8;
        }

        .sidebar-logout:hover {
            background: rgba(220, 53, 69, .15);
            color: #ff6b78;
        }

        /* =========================
   MAIN CONTENT
========================= */

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
        }

        /* Topbar */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 10px 15px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        /* Stat Card */

        .stat-card {
            height: 100%;
            padding: 22px;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 13px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        .stat-value {
            margin: 15px 0 5px;
            font-size: 26px;
            font-weight: 700;
        }

        /* Content Card */

        .content-card {
            height: 100%;
            padding: 22px;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 13px;
        }

        /* Tables */

        .table th {
            padding: 15px 10px;
            color: #778399;
            font-size: 12px;
            text-transform: uppercase;
        }

        .table td {
            padding: 16px 10px;
            vertical-align: middle;
            font-size: 14px;
        }

        /* Product Image */

        .product-img {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            object-fit: cover;
        }

        /* =========================
   RESPONSIVE
========================= */

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }

        @media (max-width: 575px) {

            .content-card,
            .stat-card {
                padding: 15px;
            }

            .topbar {
                flex-wrap: wrap;
                gap: 10px;
            }
        }


        /* Active Parent Menu */
        .sidebar-group.active>.sidebar-group-toggle {
            background: #2563eb;
            color: #fff;
        }

        .sidebar-group.active>.sidebar-group-toggle .arrow {
            color: #fff;
        }

        /* Active Submenu */
        .sidebar-submenu a.active {
            background: rgba(37, 99, 235, 0.15);
            color: #60a5fa;
            font-weight: 600;
        }
    </style>

    @stack('styles')
</head>

<body data-admin-theme="light">

    <!-- Sidebar -->

    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="main-content">


        @yield('content')

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Sales',
                    data: [12000, 19000, 15000, 25000, 22000, 35000, 30000, 42000, 38000, 50000, 45000,
                        60000
                    ],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,.1)',
                    fill: true,
                    tension: .4,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        new Chart(document.getElementById('orderChart'), {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [65, 20, 15],
                    backgroundColor: ['#2563eb', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $('.summernote').each(function() {

                if ($(this).next('.note-editor').length) {
                    return;
                }

                $(this).summernote({
                    height: 250,

                    placeholder: 'Write description here...',

                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview']]
                    ],

                    callbacks: {
                        onImageUpload: function(files) {

                            let editor = $(this);

                            for (let i = 0; i < files.length; i++) {

                                let formData = new FormData();

                                formData.append('image', files[i]);
                                formData.append('_token', '{{ csrf_token() }}');

                                $.ajax({
                                    url: '{{ route('summernote.upload') }}',
                                    method: 'POST',
                                    data: formData,
                                    contentType: false,
                                    processData: false,

                                    success: function(response) {
                                        editor.summernote(
                                            'insertImage',
                                            response.url
                                        );
                                    },

                                    error: function(xhr) {
                                        alert(
                                            xhr.responseJSON?.message ||
                                            'Image upload failed!'
                                        );
                                    }
                                });
                            }
                        }
                    }
                });
            });
        });
    </script>
    <script>
        document.querySelectorAll('.sidebar-group-toggle').forEach(button => {
            button.addEventListener('click', function() {

                const currentGroup = this.closest('.sidebar-group');
                const isOpen = currentGroup.classList.contains('open');

                // Close other groups
                document.querySelectorAll('.sidebar-group').forEach(group => {
                    group.classList.remove('open');
                });

                // Toggle current group
                if (!isOpen) {
                    currentGroup.classList.add('open');
                }
            });
        });
    </script>

    <script>
        (function() {
            const storageKey = 'backend_theme';
            const toggle = document.getElementById('adminThemeToggle');
            const icon = toggle.querySelector('i');

            function applyTheme(theme) {
                document.documentElement.setAttribute('data-admin-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
                document.body.setAttribute('data-admin-theme', theme);

                icon.className = theme === 'dark' ?
                    'bi bi-sun-fill' :
                    'bi bi-moon-stars-fill';
            }

            applyTheme(localStorage.getItem(storageKey) || 'light');

            toggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-admin-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                localStorage.setItem(storageKey, newTheme);
                applyTheme(newTheme);
            });
        })();
    </script>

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
