<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImagePresets extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'width',
        'height',
        'status',
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'status' => 'boolean',
    ];

    public function scopeActive($query, $status)
    {
        return $query->where('status', $status);
    }
}
