<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'description',
        'office_phone',
        'mobile',
        'email',
        'facebook',
        'linkedin',
        'instagram',
        'pinterest',
        'image',
        'team_type',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
