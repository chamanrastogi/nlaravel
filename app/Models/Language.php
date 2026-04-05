<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'code',
        'is_default',
        'is_rtl',
        'status',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_rtl' => 'boolean',
        'status' => 'boolean',
    ];
}
