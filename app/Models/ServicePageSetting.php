<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePageSetting extends Model
{
    protected $fillable = [
        'banner_title',
        'banner_subtitle',
        'main_heading',
        'main_description',
        'second_description',

    ];
}
