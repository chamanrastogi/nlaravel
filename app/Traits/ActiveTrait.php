<?php
namespace App\Traits;


use Illuminate\Http\Request;

trait HasActiveScope
{
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}