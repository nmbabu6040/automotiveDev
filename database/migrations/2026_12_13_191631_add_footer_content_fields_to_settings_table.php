<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->text('footer_newsletter_description')->nullable();

            $table->string('footer_newsletter_title')->nullable();

            $table->string('footer_tweet_title')->nullable();

            $table->text('footer_tweet_one')->nullable();

            $table->text('footer_tweet_two')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_newsletter_description',
                'footer_newsletter_title',
                'footer_tweet_title',
                'footer_tweet_one',
                'footer_tweet_two',
            ]);
        });
    }
};
