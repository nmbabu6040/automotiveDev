
<?php

use Illuminate\Support\Facades\Route;

// Frontend Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\InventoryController as FrontendInventoryController;
use App\Http\Controllers\Frontend\InquiryController as FrontendInquiryController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\BlogCommentController as FrontendBlogCommentController;
use App\Http\Controllers\Frontend\NewsletterSubscriptionController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\TeamController;
use App\Http\Controllers\Frontend\AccountController;

// Admin Controllers
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\VehicleFeatureController;
use App\Http\Controllers\Admin\TestDriveCtaController;
use App\Http\Controllers\Admin\FeaturedItemController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceCounterController;
use App\Http\Controllers\Admin\ServicePageSettingController;
use App\Http\Controllers\Admin\ServiceConsiderationController;
use App\Http\Controllers\Admin\ServiceHighlightController;
use App\Http\Controllers\Admin\ServiceBrandController;
use App\Http\Controllers\Admin\HomepageInventorySectionController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\SummernoteController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogCommentController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\BlogWhyChooseController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\AboutPageSettingController;
use App\Http\Controllers\Admin\AboutSpecializationController;
use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\TermsPageSettingController;
use App\Http\Controllers\Admin\PrivacyPolicySettingController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\BackupController;



/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Inventory
Route::get('/inventory', [HomeController::class, 'inventory'])->name('inventory');

Route::get('/inventory/compare', [FrontendInventoryController::class, 'compare'])
    ->name('frontend.inventories.compare');

Route::get('/inventory/{inventory:slug}', [FrontendInventoryController::class, 'show'])
    ->name('frontend.inventories.show');

Route::post('/inquiry/store', [FrontendInquiryController::class, 'store'])
    ->name('frontend.inquiries.store');



// Company Pages
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/services', [HomeController::class, 'services'])->name('services');

Route::get('/portfolio', [HomeController::class, 'portfolio'])->name('portfolio');

Route::get('/team', [TeamController::class, 'index'])
    ->name('frontend.team');

// Blog
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');

Route::get('/blog/{slug}', [FrontendBlogController::class, 'show'])
    ->name('blog.details');

Route::post('/blog/{slug}/comments', [FrontendBlogCommentController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('blog.comments.store');

// Information Pages
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])
    ->name('privacy-policy');

Route::get('/terms-and-conditions', [HomeController::class, 'terms'])
    ->name('terms');

// Contact
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('frontend.contact.store');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterSubscriptionController::class, 'store'])
    ->name('newsletter.subscribe');


// customer account
Route::middleware('auth')->group(function () {

    Route::get('/my-account', [AccountController::class, 'index'])
        ->name('account.dashboard');

    Route::get('/my-account/inquiries/{id}', [AccountController::class, 'showInquiry'])
        ->name('account.inquiries.show');
});




/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'permission:dashboard.view'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Website Settings
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', [SettingsController::class, 'edit'])
        ->name('settings.edit');

    Route::post('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');


    /*
    |--------------------------------------------------------------------------
    | Homepage Management
    |--------------------------------------------------------------------------
    */

    // Hero Slides
    Route::get('/hero-slides', [HeroSlideController::class, 'index'])
        ->name('hero-slides.index');

    Route::get('/hero-slides/create', [HeroSlideController::class, 'create'])
        ->name('hero-slides.create');

    Route::post('/hero-slides', [HeroSlideController::class, 'store'])
        ->name('hero-slides.store');

    Route::get('/hero-slides/{heroSlide}/edit', [HeroSlideController::class, 'edit'])
        ->name('hero-slides.edit');

    Route::put('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update'])
        ->name('hero-slides.update');

    Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy'])
        ->name('hero-slides.destroy');


    // Test Drive CTA
    Route::get('/test-drive-cta', [TestDriveCtaController::class, 'edit'])
        ->name('test-drive-cta.edit');

    Route::put('/test-drive-cta', [TestDriveCtaController::class, 'update'])
        ->name('test-drive-cta.update');


    // Featured Items
    Route::get('/featured-items', [FeaturedItemController::class, 'index'])
        ->name('featured-items.index');

    Route::get('/featured-items/create', [FeaturedItemController::class, 'create'])
        ->name('featured-items.create');

    Route::post('/featured-items', [FeaturedItemController::class, 'store'])
        ->name('featured-items.store');

    Route::get('/featured-items/{featuredItem}/edit', [FeaturedItemController::class, 'edit'])
        ->name('featured-items.edit');

    Route::put('/featured-items/{featuredItem}', [FeaturedItemController::class, 'update'])
        ->name('featured-items.update');

    Route::delete('/featured-items/{featuredItem}', [FeaturedItemController::class, 'destroy'])
        ->name('featured-items.destroy');


    // Homepage Inventory Section
    Route::get('/homepage-inventory-section', [HomepageInventorySectionController::class, 'edit'])
        ->name('homepage-inventory-section.edit');

    Route::put('/homepage-inventory-section', [HomepageInventorySectionController::class, 'update'])
        ->name('homepage-inventory-section.update');


    /*
    |--------------------------------------------------------------------------
    | Inventory Management
    |--------------------------------------------------------------------------
    */

    // Inventories
    Route::get('/inventories', [InventoryController::class, 'index'])
        ->name('inventories.index');

    Route::get('/inventories/create', [InventoryController::class, 'create'])
        ->name('inventories.create');

    Route::post('/inventories', [InventoryController::class, 'store'])
        ->name('inventories.store');

    Route::get('/inventories/{inventory}/edit', [InventoryController::class, 'edit'])
        ->name('inventories.edit');

    Route::put('/inventories/{inventory}', [InventoryController::class, 'update'])
        ->name('inventories.update');

    Route::delete('/inventories/{inventory}', [InventoryController::class, 'destroy'])
        ->name('inventories.destroy');

    // Inventory Images
    Route::post('/inventories/{inventory}/images', [InventoryController::class, 'uploadImages'])
        ->name('inventories.images.upload');

    Route::delete('/inventories/{inventory}/images/{image}', [InventoryController::class, 'deleteImage'])
        ->name('inventories.images.delete');

    Route::patch('/inventories/{inventory}/images/{image}/primary', [InventoryController::class, 'setPrimaryImage'])
        ->name('inventories.images.primary');


    // Vehicle Features
    Route::get('/vehicle-features', [VehicleFeatureController::class, 'index'])
        ->name('vehicle-features.index');

    Route::get('/vehicle-features/create', [VehicleFeatureController::class, 'create'])
        ->name('vehicle-features.create');

    Route::post('/vehicle-features', [VehicleFeatureController::class, 'store'])
        ->name('vehicle-features.store');

    Route::get('/vehicle-features/{vehicleFeature}/edit', [VehicleFeatureController::class, 'edit'])
        ->name('vehicle-features.edit');

    Route::put('/vehicle-features/{vehicleFeature}', [VehicleFeatureController::class, 'update'])
        ->name('vehicle-features.update');

    Route::delete('/vehicle-features/{vehicleFeature}', [VehicleFeatureController::class, 'destroy'])
        ->name('vehicle-features.destroy');


    /*
    |--------------------------------------------------------------------------
    | Services Management
    |--------------------------------------------------------------------------
    */

    // Home Services
    Route::get('/services-crud', [ServiceController::class, 'index'])
        ->name('services-crud.index');

    Route::get('/services-crud/create', [ServiceController::class, 'create'])
        ->name('services-crud.create');

    Route::post('/services-crud', [ServiceController::class, 'store'])
        ->name('services-crud.store');

    Route::get('/services-crud/{service}/edit', [ServiceController::class, 'edit'])
        ->name('services-crud.edit');

    Route::put('/services-crud/{service}', [ServiceController::class, 'update'])
        ->name('services-crud.update');

    Route::delete('/services-crud/{service}', [ServiceController::class, 'destroy'])
        ->name('services-crud.destroy');


    // Service Counters
    Route::get('/counters', [ServiceCounterController::class, 'index'])
        ->name('counters-crud.index');

    Route::get('/counters/create', [ServiceCounterController::class, 'create'])
        ->name('counters-crud.create');

    Route::post('/counters', [ServiceCounterController::class, 'store'])
        ->name('counters-crud.store');

    Route::get('/counters/{serviceCounter}/edit', [ServiceCounterController::class, 'edit'])
        ->name('counters-crud.edit');

    Route::put('/counters/{serviceCounter}', [ServiceCounterController::class, 'update'])
        ->name('counters-crud.update');

    Route::delete('/counters/{serviceCounter}', [ServiceCounterController::class, 'destroy'])
        ->name('counters-crud.destroy');


    // Service Page Settings
    Route::get('/service-page-settings', [ServicePageSettingController::class, 'edit'])
        ->name('service-page-settings.edit');

    Route::put('/service-page-settings', [ServicePageSettingController::class, 'update'])
        ->name('service-page-settings.update');


    // Service Considerations
    Route::get('/service-considerations', [ServiceConsiderationController::class, 'index'])
        ->name('service-considerations.index');

    Route::get('/service-considerations/create', [ServiceConsiderationController::class, 'create'])
        ->name('service-considerations.create');

    Route::post('/service-considerations', [ServiceConsiderationController::class, 'store'])
        ->name('service-considerations.store');

    Route::get('/service-considerations/{serviceConsideration}/edit', [ServiceConsiderationController::class, 'edit'])
        ->name('service-considerations.edit');

    Route::put('/service-considerations/{serviceConsideration}', [ServiceConsiderationController::class, 'update'])
        ->name('service-considerations.update');

    Route::delete('/service-considerations/{serviceConsideration}', [ServiceConsiderationController::class, 'destroy'])
        ->name('service-considerations.destroy');


    // Service Highlights
    Route::get('/service-highlights', [ServiceHighlightController::class, 'index'])
        ->name('service-highlights.index');

    Route::get('/service-highlights/create', [ServiceHighlightController::class, 'create'])
        ->name('service-highlights.create');

    Route::post('/service-highlights', [ServiceHighlightController::class, 'store'])
        ->name('service-highlights.store');

    Route::get('/service-highlights/{serviceHighlight}/edit', [ServiceHighlightController::class, 'edit'])
        ->name('service-highlights.edit');

    Route::put('/service-highlights/{serviceHighlight}', [ServiceHighlightController::class, 'update'])
        ->name('service-highlights.update');

    Route::delete('/service-highlights/{serviceHighlight}', [ServiceHighlightController::class, 'destroy'])
        ->name('service-highlights.destroy');


    // Service Brands
    Route::get('/service-brands', [ServiceBrandController::class, 'index'])
        ->name('service-brands.index');

    Route::get('/service-brands/create', [ServiceBrandController::class, 'create'])
        ->name('service-brands.create');

    Route::post('/service-brands', [ServiceBrandController::class, 'store'])
        ->name('service-brands.store');

    Route::get('/service-brands/{serviceBrand}/edit', [ServiceBrandController::class, 'edit'])
        ->name('service-brands.edit');

    Route::put('/service-brands/{serviceBrand}', [ServiceBrandController::class, 'update'])
        ->name('service-brands.update');

    Route::delete('/service-brands/{serviceBrand}', [ServiceBrandController::class, 'destroy'])
        ->name('service-brands.destroy');


    /*
    |--------------------------------------------------------------------------
    | Company Management
    |--------------------------------------------------------------------------
    */

    // Team Members
    Route::get('/team-members', [TeamMemberController::class, 'index'])
        ->name('team-members.index');

    Route::get('/team-members/create', [TeamMemberController::class, 'create'])
        ->name('team-members.create');

    Route::post('/team-members', [TeamMemberController::class, 'store'])
        ->name('team-members.store');

    Route::get('/team-members/{teamMember}/edit', [TeamMemberController::class, 'edit'])
        ->name('team-members.edit');

    Route::put('/team-members/{teamMember}', [TeamMemberController::class, 'update'])
        ->name('team-members.update');

    Route::delete('/team-members/{teamMember}', [TeamMemberController::class, 'destroy'])
        ->name('team-members.destroy');


    // Portfolio
    Route::get('/portfolios', [PortfolioController::class, 'index'])
        ->name('portfolios.index');

    Route::get('/portfolios/create', [PortfolioController::class, 'create'])
        ->name('portfolios.create');

    Route::post('/portfolios', [PortfolioController::class, 'store'])
        ->name('portfolios.store');

    Route::get('/portfolios/{portfolio}/edit', [PortfolioController::class, 'edit'])
        ->name('portfolios.edit');

    Route::put('/portfolios/{portfolio}', [PortfolioController::class, 'update'])
        ->name('portfolios.update');

    Route::delete('/portfolios/{portfolio}', [PortfolioController::class, 'destroy'])
        ->name('portfolios.destroy');


    // Testimonials
    Route::get('/testimonials', [TestimonialController::class, 'index'])
        ->name('testimonials.index');

    Route::get('/testimonials/create', [TestimonialController::class, 'create'])
        ->name('testimonials.create');

    Route::post('/testimonials', [TestimonialController::class, 'store'])
        ->name('testimonials.store');

    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])
        ->name('testimonials.edit');

    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])
        ->name('testimonials.update');

    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])
        ->name('testimonials.destroy');


    /*
    |--------------------------------------------------------------------------
    | Blog Management
    |--------------------------------------------------------------------------
    */

    // Blogs
    Route::get('/blogs', [BlogController::class, 'index'])
        ->name('blogs.index');

    Route::get('/blogs/create', [BlogController::class, 'create'])
        ->name('blogs.create');

    Route::post('/blogs', [BlogController::class, 'store'])
        ->name('blogs.store');

    Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])
        ->name('blogs.edit');

    Route::put('/blogs/{blog}', [BlogController::class, 'update'])
        ->name('blogs.update');

    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy'])
        ->name('blogs.destroy');


    // Blog Categories
    Route::get('/blog-categories', [BlogCategoryController::class, 'index'])
        ->name('blog-categories.index');

    Route::get('/blog-categories/create', [BlogCategoryController::class, 'create'])
        ->name('blog-categories.create');

    Route::post('/blog-categories', [BlogCategoryController::class, 'store'])
        ->name('blog-categories.store');

    Route::get('/blog-categories/{blogCategory}/edit', [BlogCategoryController::class, 'edit'])
        ->name('blog-categories.edit');

    Route::put('/blog-categories/{blogCategory}', [BlogCategoryController::class, 'update'])
        ->name('blog-categories.update');

    Route::delete('/blog-categories/{blogCategory}', [BlogCategoryController::class, 'destroy'])
        ->name('blog-categories.destroy');


    // Blog Tags
    Route::get('/blog-tags', [BlogTagController::class, 'index'])
        ->name('blog-tags.index');

    Route::get('/blog-tags/create', [BlogTagController::class, 'create'])
        ->name('blog-tags.create');

    Route::post('/blog-tags', [BlogTagController::class, 'store'])
        ->name('blog-tags.store');

    Route::get('/blog-tags/{blogTag}/edit', [BlogTagController::class, 'edit'])
        ->name('blog-tags.edit');

    Route::put('/blog-tags/{blogTag}', [BlogTagController::class, 'update'])
        ->name('blog-tags.update');

    Route::delete('/blog-tags/{blogTag}', [BlogTagController::class, 'destroy'])
        ->name('blog-tags.destroy');


    // Blog Why Choose Us
    Route::get('/blog-why-chooses', [BlogWhyChooseController::class, 'index'])
        ->name('blog-why-chooses.index');

    Route::get('/blog-why-chooses/create', [BlogWhyChooseController::class, 'create'])
        ->name('blog-why-chooses.create');

    Route::post('/blog-why-chooses', [BlogWhyChooseController::class, 'store'])
        ->name('blog-why-chooses.store');

    Route::get('/blog-why-chooses/{blogWhyChoose}/edit', [BlogWhyChooseController::class, 'edit'])
        ->name('blog-why-chooses.edit');

    Route::put('/blog-why-chooses/{blogWhyChoose}', [BlogWhyChooseController::class, 'update'])
        ->name('blog-why-chooses.update');

    Route::delete('/blog-why-chooses/{blogWhyChoose}', [BlogWhyChooseController::class, 'destroy'])
        ->name('blog-why-chooses.destroy');


    // Blog Comments
    Route::get('/blog-comments', [BlogCommentController::class, 'index'])
        ->name('blog-comments.index');

    Route::patch('/blog-comments/{comment}/status', [BlogCommentController::class, 'updateStatus'])
        ->name('blog-comments.status');

    Route::delete('/blog-comments/{comment}', [BlogCommentController::class, 'destroy'])
        ->name('blog-comments.destroy');


    /*
    |--------------------------------------------------------------------------
    | Website Pages
    |--------------------------------------------------------------------------
    */

    // About Page Settings
    Route::get('/about-page-settings', [AboutPageSettingController::class, 'index'])
        ->name('about-page-settings.index');

    Route::get('/about-page-settings/create', [AboutPageSettingController::class, 'create'])
        ->name('about-page-settings.create');

    Route::post('/about-page-settings', [AboutPageSettingController::class, 'store'])
        ->name('about-page-settings.store');

    Route::get('/about-page-settings/{aboutPageSetting}/edit', [AboutPageSettingController::class, 'edit'])
        ->name('about-page-settings.edit');

    Route::put('/about-page-settings/{aboutPageSetting}', [AboutPageSettingController::class, 'update'])
        ->name('about-page-settings.update');

    Route::delete('/about-page-settings/{aboutPageSetting}', [AboutPageSettingController::class, 'destroy'])
        ->name('about-page-settings.destroy');


    // About Specializations
    Route::get('/about-specializations', [AboutSpecializationController::class, 'index'])
        ->name('about-specializations.index');

    Route::get('/about-specializations/create', [AboutSpecializationController::class, 'create'])
        ->name('about-specializations.create');

    Route::post('/about-specializations', [AboutSpecializationController::class, 'store'])
        ->name('about-specializations.store');

    Route::get('/about-specializations/{aboutSpecialization}/edit', [AboutSpecializationController::class, 'edit'])
        ->name('about-specializations.edit');

    Route::put('/about-specializations/{aboutSpecialization}', [AboutSpecializationController::class, 'update'])
        ->name('about-specializations.update');

    Route::delete('/about-specializations/{aboutSpecialization}', [AboutSpecializationController::class, 'destroy'])
        ->name('about-specializations.destroy');


    // FAQ Categories
    Route::get('/faq-categories', [FaqCategoryController::class, 'index'])
        ->name('faq-categories.index');

    Route::get('/faq-categories/create', [FaqCategoryController::class, 'create'])
        ->name('faq-categories.create');

    Route::post('/faq-categories', [FaqCategoryController::class, 'store'])
        ->name('faq-categories.store');

    Route::get('/faq-categories/{faqCategory}/edit', [FaqCategoryController::class, 'edit'])
        ->name('faq-categories.edit');

    Route::put('/faq-categories/{faqCategory}', [FaqCategoryController::class, 'update'])
        ->name('faq-categories.update');

    Route::delete('/faq-categories/{faqCategory}', [FaqCategoryController::class, 'destroy'])
        ->name('faq-categories.destroy');


    // FAQs
    Route::get('/faqs', [FaqController::class, 'index'])
        ->name('faqs.index');

    Route::get('/faqs/create', [FaqController::class, 'create'])
        ->name('faqs.create');

    Route::post('/faqs', [FaqController::class, 'store'])
        ->name('faqs.store');

    Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])
        ->name('faqs.edit');

    Route::put('/faqs/{faq}', [FaqController::class, 'update'])
        ->name('faqs.update');

    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])
        ->name('faqs.destroy');


    // Terms & Conditions
    Route::get('/terms-page-settings', [TermsPageSettingController::class, 'edit'])
        ->name('terms-page-settings.edit');

    Route::put('/terms-page-settings', [TermsPageSettingController::class, 'update'])
        ->name('terms-page-settings.update');


    // Privacy Policy
    Route::get('/privacy-policy-settings', [PrivacyPolicySettingController::class, 'edit'])
        ->name('privacy-policy-settings.edit');

    Route::put('/privacy-policy-settings', [PrivacyPolicySettingController::class, 'update'])
        ->name('privacy-policy-settings.update');


    /*
    |--------------------------------------------------------------------------
    | Messages & Inquiries
    |--------------------------------------------------------------------------
    */

    // Inquiries
    Route::get('/inquiries', [InquiryController::class, 'index'])
        ->name('inquiries.index');

    Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])
        ->name('inquiries.show');

    Route::put('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])
        ->name('inquiries.update-status');

    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])
        ->name('inquiries.destroy');


    // Contact Messages
    Route::get('/contact-messages', [ContactMessageController::class, 'index'])
        ->name('contact-messages.index');

    Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
        ->name('contact-messages.show');

    Route::post('/contact-messages/{contactMessage}/reply', [ContactMessageController::class, 'reply'])
        ->name('contact-messages.reply');

    Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])
        ->name('contact-messages.destroy');


    // Business Hours
    Route::get('/business-hours', [BusinessHourController::class, 'index'])
        ->name('business-hours.index');

    Route::get('/business-hours/create', [BusinessHourController::class, 'create'])
        ->name('business-hours.create');

    Route::post('/business-hours', [BusinessHourController::class, 'store'])
        ->name('business-hours.store');

    Route::get('/business-hours/{businessHour}/edit', [BusinessHourController::class, 'edit'])
        ->name('business-hours.edit');

    Route::put('/business-hours/{businessHour}', [BusinessHourController::class, 'update'])
        ->name('business-hours.update');

    Route::delete('/business-hours/{businessHour}', [BusinessHourController::class, 'destroy'])
        ->name('business-hours.destroy');


    // Newsletter Subscribers
    Route::get('/newsletter-subscribers', [NewsletterSubscriberController::class, 'index'])
        ->name('newsletter-subscribers.index');

    Route::get('/newsletter-subscribers/export', [NewsletterSubscriberController::class, 'export'])
        ->name('newsletter-subscribers.export');

    Route::patch('/newsletter-subscribers/{id}/status', [NewsletterSubscriberController::class, 'updateStatus'])
        ->name('newsletter-subscribers.status');

    Route::delete('/newsletter-subscribers/{id}', [NewsletterSubscriberController::class, 'destroy'])
        ->name('newsletter-subscribers.destroy');


    /*
    |--------------------------------------------------------------------------
    | User & Role Management
    |--------------------------------------------------------------------------
    */

    // Users
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:users.view')
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:users.create')
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:users.create')
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('permission:users.edit')
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('permission:users.edit')
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:users.delete')
        ->name('users.destroy');


    // Roles
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:roles.view')
        ->name('roles.index');

    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:roles.create')
        ->name('roles.create');

    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:roles.create')
        ->name('roles.store');

    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:roles.edit')
        ->name('roles.edit');

    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:roles.edit')
        ->name('roles.update');

    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:roles.delete')
        ->name('roles.destroy');


    /*
    |--------------------------------------------------------------------------
    | Summernote Image Upload
    |--------------------------------------------------------------------------
    */

    Route::post('/summernote/upload', [SummernoteController::class, 'upload'])
        ->name('summernote.upload');
});


/*
|--------------------------------------------------------------------------
| Authenticated User Profile Routes
|--------------------------------------------------------------------------
|
| These routes are available to all authenticated users, including customers.
|
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // Backup Management
    Route::get('/admin/backups', [BackupController::class, 'index'])
        ->name('backups.index');

    Route::post('/admin/backups', [BackupController::class, 'store'])
        ->name('backups.store');

    Route::get('/admin/backups/{filename}/download', [BackupController::class, 'download'])
        ->name('backups.download');

    Route::delete('/admin/backups/{filename}', [BackupController::class, 'destroy'])
        ->name('backups.destroy');
});

Route::middleware(['auth', 'verified', 'permission:dashboard.view'])->group(function () {

    Route::get('/admin/maintenance-settings', [MaintenanceController::class, 'index'])
        ->name('maintenance.index');

    Route::put('/admin/maintenance-settings', [MaintenanceController::class, 'update'])
        ->name('maintenance.update');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
