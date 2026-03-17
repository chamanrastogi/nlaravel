<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'logo',
        'favicon',
        'site_title',
        'app_name',
        'phone',
        'email',
    ];

    public $timestamps = false;
}
