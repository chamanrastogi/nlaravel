<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ImagePresets extends Model
{
    protected $connection = 'mongodb';
    public $timestamps = false;

    protected $guarded = [];

    public function scopeActive($query, $status)
    {
        return $query->where('status', $status);
    }
}
