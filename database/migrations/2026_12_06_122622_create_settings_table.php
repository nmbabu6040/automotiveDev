
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // General Settings
            $table->string('site_name')->nullable();
            $table->string('site_title')->nullable();
            $table->text('site_description')->nullable();
            $table->text('site_keywords')->nullable();

            // Logo & Favicon
            $table->string('header_logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('site_favicon')->nullable();

            // Contact Information
            $table->string('site_email')->nullable();
            $table->string('site_phone')->nullable();
            $table->text('site_address')->nullable();

            // Social Links
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();

            // Footer Settings
            $table->text('footer_text')->nullable();
            $table->text('copyright_text')->nullable();

            // Integrations
            $table->text('google_analytics')->nullable();
            $table->text('google_maps')->nullable();

            // SEO Settings
            $table->string('seo_meta_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            $table->text('seo_meta_keywords')->nullable();
            $table->string('seo_meta_image')->nullable();
            $table->string('seo_meta_author')->nullable();
            $table->string('seo_meta_robots')->nullable();
            $table->string('seo_meta_canonical')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
