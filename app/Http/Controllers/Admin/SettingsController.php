<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Edit Settings
    |--------------------------------------------------------------------------
    | এই function দিয়ে database থেকে settings নিয়ে edit page-এ পাঠাবো।
    */

    public function edit()
    {
        // Database থেকে প্রথম Settings record নিয়ে আসবে
        $settings = Settings::first();

        // Settings edit page-এ data পাঠাবে
        return view('admin.settings.edit', compact('settings'));
    }


    /*
    |--------------------------------------------------------------------------
    | Update Settings
    |--------------------------------------------------------------------------
    | এই function দিয়ে form থেকে আসা data database-এ save/update করবো।
    */

    public function update(Request $request)
    {
        // 1. Form-এর data validation
        $request->validate([

            // General Settings
            'site_name' => 'nullable|string|max:255',
            'site_title' => 'nullable|string|max:255',
            'site_description' => 'nullable|string',
            'site_keywords' => 'nullable|string',

            // Logo & Favicon
            'header_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'site_favicon' => 'nullable|image|mimes:jpg,jpeg,png,ico,webp|max:1024',

            // Contact Information
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:50',
            'site_address' => 'nullable|string|max:500',

            // Social Media
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',

            // Footer
            'footer_text' => 'nullable|string',
            'copyright_text' => 'nullable|string',

            // Integrations
            'google_analytics' => 'nullable|string',
            'google_maps' => 'nullable|string',

            'footer_newsletter_title' => 'nullable|string|max:255',
            'footer_newsletter_description' => 'nullable|string',
            'footer_tweet_title' => 'nullable|string|max:255',
            'footer_tweet_one' => 'nullable|string',
            'footer_tweet_two' => 'nullable|string',

            // SEO Settings
            'seo_meta_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string',
            'seo_meta_keywords' => 'nullable|string',
            'seo_meta_author' => 'nullable|string|max:255',
            'seo_meta_robots' => [
                'nullable',
                \Illuminate\Validation\Rule::in([
                    'index, follow',
                    'noindex, follow',
                    'noindex, nofollow',
                ]),
            ],
            'seo_meta_canonical' => 'nullable|url|max:255',

            // SEO Image
            'seo_meta_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        // 2. Database থেকে আগের Settings নিয়ে আসবে
        // না থাকলে নতুন record তৈরি করবে
        $settings = Settings::firstOrNew();


        // 3. Form-এর সব সাধারণ data নিয়ে আসবে
        $data = $request->except([
            '_token',
            'header_logo',
            'footer_logo',
            'site_favicon',
            'seo_meta_image',
        ]);


        // 4. Logo এবং Image Upload
        $imageFields = [
            'header_logo',
            'footer_logo',
            'site_favicon',
            'seo_meta_image',
        ];

        foreach ($imageFields as $field) {

            // নতুন image upload করা হয়েছে কিনা চেক করবে
            if ($request->hasFile($field)) {

                // আগের image path নিয়ে রাখবে
                $oldImage = $settings->$field;

                // নতুন image public storage-এ upload করবে
                $newImage = $request->file($field)->store('settings', 'public');

                // Database-এ নতুন image path রাখবে
                $data[$field] = $newImage;

                // নতুন image upload সফল হলে পুরোনো image delete করবে
                if ($oldImage && $newImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        }


        // 5. Database-এ Settings Save / Update করবে
        $settings->fill($data);
        $settings->save();

        // 6. পুরোনো Settings Cache clear করবে
        Cache::forget('site_settings');


        // 6. Success message দিয়ে settings page-এ ফেরত পাঠাবে
        return redirect()
            ->route('settings.edit')
            ->with('success', 'Website settings updated successfully!');
    }
}
