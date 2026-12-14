<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}">
            <i class="bi bi-car-front-fill"></i>
            <span>Automotive</span>
        </a>
    </div>

    {{-- Dashboard --}}
    @can('dashboard.view')
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
        </div>
    @endcan

    {{-- Homepage Management --}}
    @can('hero-slides.manage')
        @php $canHomepage = true; @endphp
    @else
        @php
            $canHomepage = auth()
                ->user()
                ->canAny(['featured-items.manage', 'homepage-settings.manage']);
        @endphp
    @endcan

    @if ($canHomepage)
        <div
            class="sidebar-group {{ request()->routeIs('hero-slides.*', 'featured-items.*', 'homepage-inventory-section.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('hero-slides.*', 'featured-items.*', 'homepage-inventory-section.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-house-door"></i>
                    Homepage
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @can('hero-slides.manage')
                    <a href="{{ route('hero-slides.index') }}"
                        class="{{ request()->routeIs('hero-slides.*') ? 'active' : '' }}">
                        Hero Slides
                    </a>
                @endcan

                @can('featured-items.manage')
                    <a href="{{ route('featured-items.index') }}"
                        class="{{ request()->routeIs('featured-items.*') ? 'active' : '' }}">
                        Featured Items
                    </a>
                @endcan

                @can('homepage-settings.manage')
                    <a href="{{ route('homepage-inventory-section.edit') }}"
                        class="{{ request()->routeIs('homepage-inventory-section.*') ? 'active' : '' }}">
                        Inventory Section
                    </a>
                @endcan
            </div>
        </div>
    @endif

    {{-- Inventory Management --}}
    @canany(['inventories.view', 'inventories.create', 'inventories.edit', 'inventories.delete'])
        <div class="sidebar-group {{ request()->routeIs('inventories.*', 'vehicle-features.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('inventories.*', 'vehicle-features.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-car-front"></i>
                    Inventory
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @can('inventories.view')
                    <a href="{{ route('inventories.index') }}"
                        class="{{ request()->routeIs('inventories.*') ? 'active' : '' }}">
                        All Vehicles
                    </a>

                    <a href="{{ route('vehicle-features.index') }}"
                        class="{{ request()->routeIs('vehicle-features.*') ? 'active' : '' }}">
                        Vehicle Features
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- Service Management --}}
    @canany(['services.view', 'services.manage'])
        <div
            class="sidebar-group {{ request()->routeIs('test-drive-cta.*', 'services-crud.*', 'counters-crud.*', 'service-page-settings.*', 'service-considerations.*', 'service-highlights.*', 'service-brands.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('test-drive-cta.*', 'services-crud.*', 'counters-crud.*', 'service-page-settings.*', 'service-considerations.*', 'service-highlights.*', 'service-brands.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-tools"></i>
                    Services
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @can('services.manage')
                    <a href="{{ route('test-drive-cta.edit') }}"
                        class="{{ request()->routeIs('test-drive-cta.*') ? 'active' : '' }}">
                        Test Drive CTA
                    </a>

                    <a href="{{ route('services-crud.index') }}"
                        class="{{ request()->routeIs('services-crud.*') ? 'active' : '' }}">
                        Home Services
                    </a>

                    <a href="{{ route('counters-crud.index') }}"
                        class="{{ request()->routeIs('counters-crud.*') ? 'active' : '' }}">
                        Service Counters
                    </a>

                    <a href="{{ route('service-page-settings.edit') }}"
                        class="{{ request()->routeIs('service-page-settings.*') ? 'active' : '' }}">
                        Service Page Settings
                    </a>

                    <a href="{{ route('service-considerations.index') }}"
                        class="{{ request()->routeIs('service-considerations.*') ? 'active' : '' }}">
                        Service Considerations
                    </a>

                    <a href="{{ route('service-highlights.index') }}"
                        class="{{ request()->routeIs('service-highlights.*') ? 'active' : '' }}">
                        Service Highlights
                    </a>

                    <a href="{{ route('service-brands.index') }}"
                        class="{{ request()->routeIs('service-brands.*') ? 'active' : '' }}">
                        Service Brands
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- Company Management --}}
    @canany(['team.manage', 'portfolio.manage', 'testimonials.manage'])
        <div
            class="sidebar-group {{ request()->routeIs('team-members.*', 'portfolios.*', 'testimonials.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('team-members.*', 'portfolios.*', 'testimonials.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-building"></i>
                    Company
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @can('team.manage')
                    <a href="{{ route('team-members.index') }}"
                        class="{{ request()->routeIs('team-members.*') ? 'active' : '' }}">
                        Team Members
                    </a>
                @endcan

                @can('portfolio.manage')
                    <a href="{{ route('portfolios.index') }}"
                        class="{{ request()->routeIs('portfolios.*') ? 'active' : '' }}">
                        Portfolio
                    </a>
                @endcan

                @can('testimonials.manage')
                    <a href="{{ route('testimonials.index') }}"
                        class="{{ request()->routeIs('testimonials.*') ? 'active' : '' }}">
                        Testimonials
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- Blog Management --}}
    @canany(['blogs.view', 'blogs.create', 'blogs.edit', 'blogs.delete', 'blog-categories.manage', 'blog-tags.manage',
        'blog-comments.manage', 'blog-why-chooses.manage'])
        <div
            class="sidebar-group {{ request()->routeIs('blogs.*', 'blog-comments.*', 'blog-categories.*', 'blog-tags.*', 'blog-why-chooses.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('blogs.*', 'blog-comments.*', 'blog-categories.*', 'blog-tags.*', 'blog-why-chooses.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-journal-text"></i>
                    Blog Management
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @canany(['blogs.view', 'blogs.create', 'blogs.edit', 'blogs.delete'])
                    <a href="{{ route('blogs.index') }}" class="{{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                        All Blogs
                    </a>
                @endcanany

                @can('blog-categories.manage')
                    <a href="{{ route('blog-categories.index') }}"
                        class="{{ request()->routeIs('blog-categories.*') ? 'active' : '' }}">
                        Categories
                    </a>
                @endcan

                @can('blog-tags.manage')
                    <a href="{{ route('blog-tags.index') }}" class="{{ request()->routeIs('blog-tags.*') ? 'active' : '' }}">
                        Tags
                    </a>
                @endcan

                @can('blog-comments.manage')
                    <a href="{{ route('blog-comments.index') }}"
                        class="{{ request()->routeIs('blog-comments.*') ? 'active' : '' }}">
                        Comments
                    </a>
                @endcan

                @can('blogs.view')
                    <a href="{{ route('blog-why-chooses.index') }}"
                        class="{{ request()->routeIs('blog-why-chooses.*') ? 'active' : '' }}">
                        Why Choose Us
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- Website Pages --}}
    @canany(['about.manage', 'faqs.manage', 'terms.manage', 'privacy-policy.manage'])
        <div
            class="sidebar-group {{ request()->routeIs('about-page-settings.*', 'about-specializations.*', 'faq-categories.*', 'faqs.*', 'terms-page-settings.*', 'privacy-policy-settings.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('about-page-settings.*', 'about-specializations.*', 'faq-categories.*', 'faqs.*', 'terms-page-settings.*', 'privacy-policy-settings.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-file-earmark-text"></i>
                    Website Pages
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @can('about.manage')
                    <a href="{{ route('about-page-settings.index') }}"
                        class="{{ request()->routeIs('about-page-settings.*') ? 'active' : '' }}">
                        About Page
                    </a>

                    <a href="{{ route('about-specializations.index') }}"
                        class="{{ request()->routeIs('about-specializations.*') ? 'active' : '' }}">
                        About Specializations
                    </a>
                @endcan

                @can('faqs.manage')
                    <a href="{{ route('faq-categories.index') }}"
                        class="{{ request()->routeIs('faq-categories.*') ? 'active' : '' }}">
                        FAQ Categories
                    </a>

                    <a href="{{ route('faqs.index') }}" class="{{ request()->routeIs('faqs.*') ? 'active' : '' }}">
                        FAQs
                    </a>
                @endcan

                @can('terms.manage')
                    <a href="{{ route('terms-page-settings.edit') }}"
                        class="{{ request()->routeIs('terms-page-settings.*') ? 'active' : '' }}">
                        Terms & Conditions
                    </a>
                @endcan

                @can('privacy-policy.manage')
                    <a href="{{ route('privacy-policy-settings.edit') }}"
                        class="{{ request()->routeIs('privacy-policy-settings.*') ? 'active' : '' }}">
                        Privacy Policy
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- Messages & Inquiries --}}
    @canany(['inquiries.view', 'inquiries.manage', 'contact-messages.view', 'contact-messages.delete',
        'newsletter.view', 'newsletter.delete'])
        <div
            class="sidebar-group {{ request()->routeIs('inquiries.*', 'contact-messages.*', 'business-hours.*', 'newsletter-subscribers.*') ? 'open active' : '' }}">

            <button type="button"
                class="sidebar-group-toggle {{ request()->routeIs('inquiries.*', 'contact-messages.*', 'business-hours.*', 'newsletter-subscribers.*') ? 'active' : '' }}">
                <span>
                    <i class="bi bi-chat-left-text"></i>
                    Messages & Inquiries
                </span>
                <i class="bi bi-chevron-down arrow"></i>
            </button>

            <div class="sidebar-submenu">
                @canany(['inquiries.view', 'inquiries.manage'])
                    <a href="{{ route('inquiries.index') }}"
                        class="{{ request()->routeIs('inquiries.*') ? 'active' : '' }}">
                        Inquiries
                    </a>
                @endcanany

                @can('contact-messages.view')
                    <a href="{{ route('contact-messages.index') }}"
                        class="{{ request()->routeIs('contact-messages.*') ? 'active' : '' }}">
                        Contact Messages

                        @php
                            $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
                        @endphp

                        @if ($unreadMessages > 0)
                            <span class="sidebar-badge">{{ $unreadMessages }}</span>
                        @endif
                    </a>
                @endcan

                @can('services.manage')
                    <a href="{{ route('business-hours.index') }}"
                        class="{{ request()->routeIs('business-hours.*') ? 'active' : '' }}">
                        Business Hours
                    </a>
                @endcan

                @can('newsletter.view')
                    <a href="{{ route('newsletter-subscribers.index') }}"
                        class="{{ request()->routeIs('newsletter-subscribers.*') ? 'active' : '' }}">
                        Newsletter Subscribers
                    </a>
                @endcan
            </div>
        </div>
    @endcanany

    {{-- User Management --}}
    @can('users.view')
        <div class="sidebar-menu">
            <a href="{{ route('users.index') }}"
                class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>User Management</span>
            </a>
        </div>
    @endcan

    {{-- Role & Permission Management --}}
    @can('roles.view')
        <div class="sidebar-menu">
            <a href="{{ route('roles.index') }}"
                class="sidebar-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i>
                <span>Role & Permissions</span>
            </a>
        </div>
    @endcan

    {{-- Website Settings --}}
    @canany(['settings.view', 'settings.edit'])
        <div class="sidebar-menu">
            <a href="{{ route('settings.edit') }}"
                class="sidebar-link {{ request()->routeIs('settings.edit') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Website Settings</span>
            </a>
        </div>
    @endcanany

    {{-- Backup Management --}}
    @can('dashboard.view')
        <div class="sidebar-menu">
            <a href="{{ route('backups.index') }}"
                class="sidebar-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                <i class="bi bi-database-check"></i>
                <span>Backup Management</span>
            </a>
        </div>
    @endcan

    {{-- Maintenance Settings --}}
    @can('dashboard.view')
        <div class="sidebar-menu">
            <a href="{{ route('maintenance.index') }}"
                class="sidebar-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                <i class="bi bi-cone-striped"></i>
                <span>Maintenance Mode</span>
            </a>
        </div>
    @endcan

    {{-- Logout --}}
    <div class="sidebar-logout-wrapper">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>
