<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'image',
        'heading',
        'subheading',
        'description',
        'bottom_text',
        'button_text',
        'button_url',
        'position',
        'status',
        'sort_order',
    ];
}
