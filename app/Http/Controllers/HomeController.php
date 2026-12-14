<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\Inventory;
use App\Models\TestDriveCta;
use App\Models\FeaturedItem;
use App\Models\Service;
use App\Models\ServiceCounter;
use App\Models\ServicePageSetting;
use App\Models\ServiceConsideration;
use App\Models\ServiceHighlight;
use App\Models\Settings;
use App\Models\ServiceBrand;
use App\Models\HomepageInventorySection;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\BlogTag;
use App\Models\BlogCategory;
use App\Models\BlogWhyChoose;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Testimonial;
use App\Models\BusinessHour;
use App\Models\AboutPageSetting;
use App\Models\AboutSpecialization;
use App\Models\AboutWhyChoose;
use App\Models\TermsPageSetting;
use App\Models\PrivacyPolicySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    public function index()
    {

        $slides = HeroSlide::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        $inventories = Inventory::where('status', 1)
            ->with('images')
            ->latest()
            ->take(8)
            ->get();

        $testDriveCta = TestDriveCta::where('status', true)->first();

        $featuredItems = FeaturedItem::active()->orderBy('sort_order', 'asc')->get();

        $homeServices = Service::where('status', true)
            ->orderBy('sort_order', 'asc')->take(4)
            ->get();

        $counters = ServiceCounter::where('status', true)
            ->orderBy('sort_order')
            ->get();

        $inventoryYears = Inventory::where('status', true)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $inventoryMakes = Inventory::where('status', true)
            ->whereNotNull('make')
            ->distinct()
            ->orderBy('make')
            ->pluck('make');

        $inventoryModels = Inventory::where('status', true)
            ->whereNotNull('model')
            ->distinct()
            ->orderBy('model')
            ->pluck('model');

        $bodyStyles = Inventory::where('status', true)
            ->whereNotNull('body_style')
            ->distinct()
            ->orderBy('body_style')
            ->pluck('body_style');

        $transmissions = Inventory::where('status', true)
            ->whereNotNull('transmission')
            ->distinct()
            ->orderBy('transmission')
            ->pluck('transmission');

        $homepageInventorySection = HomepageInventorySection::where('status', true)
            ->first();

        $recentInventories = Inventory::where('status', 1)
            ->with('images')
            ->latest()
            ->take(10)
            ->get();

        $googleMaps = Settings::where('google_maps', '!=', null)->first();


        return view('frontend.index', compact('slides', 'inventories', 'testDriveCta', 'featuredItems', 'homeServices', 'counters', 'inventoryYears', 'inventoryMakes', 'inventoryModels', 'bodyStyles', 'transmissions', 'homepageInventorySection', 'recentInventories', 'googleMaps'));
    }



    public function inventory(Request $request)
    {
        $query = Inventory::where('status', 1)
            ->with('images');

        // Year Filter
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('min_year')) {
            $query->where('year', '>=', $request->min_year);
        }

        if ($request->filled('max_year')) {
            $query->where('year', '<=', $request->max_year);
        }

        // Make Filter
        if ($request->filled('make')) {
            $query->where('make', $request->make);
        }

        // Model Filter
        if ($request->filled('model')) {
            $query->where('model', $request->model);
        }

        // Body Style Filter
        if ($request->filled('body_style')) {
            $query->where('body_style', $request->body_style);
        }

        // Transmission Filter
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        // Fuel Type Filter
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Condition Filter
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Certified Filter
        if ($request->boolean('is_certified')) {
            $query->where('is_certified', true);
        }

        // CARFAX Verified Filter
        if ($request->boolean('is_carfax_verified')) {
            $query->where('is_carfax_verified', true);
        }

        // Brand New Filter
        if ($request->boolean('brand_new')) {
            $query->where('condition', 'new');
        }

        // Location Filter
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Existing Mileage Range Filter
        if ($request->filled('mileage')) {
            [$min, $max] = explode('-', $request->mileage);

            $query->whereBetween('mileage', [
                (int) $min,
                (int) $max
            ]);
        }

        // Homepage Mileage Filter
        if ($request->filled('min_mileage')) {
            $query->where('mileage', '>=', $request->min_mileage);
        }

        if ($request->filled('max_mileage')) {
            $query->where('mileage', '<=', $request->max_mileage);
        }

        // Existing Price Range Filter
        if ($request->filled('price')) {
            [$min, $max] = explode('-', $request->price);

            $query->whereRaw(
                'COALESCE(NULLIF(sale_price, 0), price) BETWEEN ? AND ?',
                [(float) $min, (float) $max]
            );
        }

        // Homepage Price Filter
        if ($request->filled('min_price')) {
            $query->whereRaw(
                'COALESCE(NULLIF(sale_price, 0), price) >= ?',
                [(float) $request->min_price]
            );
        }

        if ($request->filled('max_price')) {
            $query->whereRaw(
                'COALESCE(NULLIF(sale_price, 0), price) <= ?',
                [(float) $request->max_price]
            );
        }



        // Keyword Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('stock_number', 'LIKE', "%{$search}%")
                    ->orWhere('vin_number', 'LIKE', "%{$search}%")
                    ->orWhere('make', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('body_style', 'LIKE', "%{$search}%");
            });
        }


        // Sorting
        switch ($request->get('sort', 'price_asc')) {
            case 'price_desc':
                $query->orderByRaw(
                    'COALESCE(NULLIF(sale_price, 0), price) DESC'
                );
                break;

            case 'year_desc':
                $query->orderByDesc('year');
                break;

            case 'mileage_asc':
                $query->orderBy('mileage');
                break;

            case 'mileage_desc':
                $query->orderByDesc('mileage');
                break;

            default:
                $query->orderByRaw(
                    'COALESCE(NULLIF(sale_price, 0), price) ASC'
                );
                break;
        }

        // Filter Dropdown Options
        $filterData = Inventory::where('status', 1);

        $years = (clone $filterData)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $makes = (clone $filterData)
            ->whereNotNull('make')
            ->distinct()
            ->orderBy('make')
            ->pluck('make');

        $models = (clone $filterData)
            ->whereNotNull('model')
            ->distinct()
            ->orderBy('model')
            ->pluck('model');

        $bodyStyles = (clone $filterData)
            ->whereNotNull('body_style')
            ->distinct()
            ->orderBy('body_style')
            ->pluck('body_style');

        $transmissions = (clone $filterData)
            ->whereNotNull('transmission')
            ->distinct()
            ->orderBy('transmission')
            ->pluck('transmission');

        $fuelTypes = (clone $filterData)
            ->whereNotNull('fuel_type')
            ->distinct()
            ->orderBy('fuel_type')
            ->pluck('fuel_type');

        $conditions = (clone $filterData)
            ->whereNotNull('condition')
            ->distinct()
            ->orderBy('condition')
            ->pluck('condition');

        $locations = (clone $filterData)
            ->whereNotNull('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        // Pagination
        $inventories = $query->paginate(12)->withQueryString();

        return view('frontend.inventory', compact(
            'inventories',
            'years',
            'makes',
            'models',
            'bodyStyles',
            'transmissions',
            'fuelTypes',
            'conditions',
            'locations'
        ));
    }



    public function about()
    {
        $aboutPage = AboutPageSetting::where('status', true)->latest()->first();

        $specializations = AboutSpecialization::where('status', true)
            ->orderByDesc('percentage')
            ->orderBy('sort_order')
            ->get();

        $whyChooseUs = BlogWhyChoose::where('status', true)
            ->latest()
            ->get();

        $testimonials = Testimonial::where('status', true)
            ->latest()
            ->take(5)
            ->get();

        $blogs = Blog::where('status', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->withCount('approvedComments')
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        $brands = ServiceBrand::where('status', true)
            ->latest()
            ->get();

        return view('frontend.about', compact(
            'aboutPage',
            'specializations',
            'whyChooseUs',
            'testimonials',
            'blogs',
            'brands'
        ));
    }

    public function services()
    {
        $counters = ServiceCounter::where('status', true)
            ->orderBy('sort_order')
            ->get();

        $servicePageSetting = ServicePageSetting::first();

        $considerations = ServiceConsideration::where('status', true)
            ->orderBy('sort_order')
            ->get();

        $highlights = ServiceHighlight::where('status', true)
            ->orderBy('sort_order')
            ->get();

        $brands = ServiceBrand::where('status', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.services', compact('counters', 'servicePageSetting', 'considerations', 'highlights', 'brands'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        return view('frontend.portfolio', compact('portfolios'));
    }


    public function blog(Request $request)
    {
        // Published blog condition
        $publishedBlogs = function ($query) {
            $query->where('status', true)
                ->where(function ($q) {
                    $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                });
        };

        // Blog Listing Query
        $query = Blog::where('status', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Category Filter (Slug)
        if ($request->filled('category')) {
            $categorySlug = $request->category;

            $query->whereHas('blogCategory', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)
                    ->where('status', true);
            });
        }

        // Tag Filter (Slug)
        if ($request->filled('tag')) {
            $tagSlug = $request->tag;

            $query->whereHas('blogTags', function ($q) use ($tagSlug) {
                $q->where('slug', $tagSlug)
                    ->where('status', true);
            });
        }

        // Archive Filter
        if ($request->filled('year')) {
            $query->whereYear('published_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('published_at', $request->month);
        }

        // Blogs
        $blogs = $query
            ->with([
                'blogCategory',
                'blogTags'
            ])
            ->withCount('approvedComments')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        // Recent Published Posts
        $recentPosts = Blog::where('status', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->with('blogCategory')
            ->latest('published_at')
            ->latest('id')
            ->take(5)
            ->get();

        // Active Categories with Published Blog Count
        $categories = BlogCategory::where('status', true)
            ->withCount([
                'blogs' => $publishedBlogs
            ])
            ->having('blogs_count', '>', 0)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Active Tags with Published Blog Count
        $tags = BlogTag::where('status', true)
            ->withCount([
                'blogs' => $publishedBlogs
            ])
            ->having('blogs_count', '>', 0)
            ->orderBy('name')
            ->get();

        // Monthly Archives
        $archives = Blog::where('status', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->selectRaw('YEAR(published_at) as year, MONTH(published_at) as month, COUNT(*) as total')
            ->groupBy('year', 'month')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->take(10)
            ->get();

        // Blog Why Choose Us
        $whyChooses = BlogWhyChoose::where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        // Active Testimonials
        $testimonials = Testimonial::where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        return view('frontend.blog', compact(
            'blogs',
            'recentPosts',
            'categories',
            'archives',
            'tags',
            'whyChooses',
            'testimonials'
        ));
    }


    public function faq(Request $request)
    {
        $faqCategories = FaqCategory::where('status', true)
            ->orderBy('sort_order')
            ->get();

        $search = $request->input('search');

        $faqs = Faq::with('category')
            ->where('status', true)
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $recentPosts = Blog::where('status', true)
            ->latest()
            ->take(5)
            ->get();

        $testimonials = Testimonial::where('status', true)
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.faq', compact(
            'faqCategories',
            'faqs',
            'recentPosts',
            'testimonials',
            'search'
        ));
    }


    public function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicySetting::where('status', true)->firstOrFail();

        return view('frontend.privacy-policy', compact('privacyPolicy'));
    }

    public function terms()
    {
        $termsPage = TermsPageSetting::where('status', true)->firstOrFail();

        return view('frontend.terms-and-conditions', compact('termsPage'));
    }

    public function contact()
    {
        $settings = Settings::first();

        $businessHours = BusinessHour::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('department');

        return view('frontend.contact', compact(
            'settings',
            'businessHours'
        ));
    }
}
