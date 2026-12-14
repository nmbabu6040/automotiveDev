<?php

namespace App\Providers;

use App\Models\Settings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        // Bootstrap 5 Pagination
        Paginator::useBootstrapFive();

        // Share Settings with all Blade views
        $settingsData = Cache::rememberForever('site_settings', function () {
            return Settings::first()?->getAttributes() ?? [];
        });

        $settings = new Settings();

        if (!empty($settingsData)) {
            $settings->setRawAttributes($settingsData, true);
        }

        View::share('settings', $settings);
    }
}
