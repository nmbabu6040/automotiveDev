<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{

    protected $fillable = [

        'footer_newsletter_description',
        'footer_newsletter_title',
        'footer_tweet_title',
        'footer_tweet_one',
        'footer_tweet_two',

        'site_name',
        'site_title',
        'site_description',
        'site_keywords',

        'header_logo',
        'footer_logo',
        'site_favicon',

        'site_email',
        'site_phone',
        'site_address',


        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',

        'maintenance_mode',
        'maintenance_message',

        'footer_text',
        'copyright_text',


        'google_analytics',
        'google_maps',


        'seo_meta_title',
        'seo_meta_description',
        'seo_meta_keywords',
        'seo_meta_image',
        'seo_meta_author',
        'seo_meta_robots',
        'seo_meta_canonical'
    ];

    protected function casts(): array
    {
        return [
            'maintenance_mode' => 'boolean',
        ];
    }
}
