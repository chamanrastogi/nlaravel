<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class SiteSetting extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'site_settings';
    protected $guarded = [];
    public $timestamps = false;
}
