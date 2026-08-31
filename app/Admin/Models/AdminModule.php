<?php

declare(strict_types=1);

namespace App\Admin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class AdminModule extends Model
{
    protected $table = 'admin_modules';

    protected $guarded = [];

    protected $casts = [
        'fields' => 'array',
        'relationships' => 'array',
        'searchable' => 'array',
        'sortable' => 'array',
        'filterable' => 'array',
        'permissions' => 'array',
        'meta' => 'array',
        'is_detected' => 'boolean',
        'is_disabled' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    public function menuItems(): HasMany
    {
        return $this->hasMany(AdminMenuItem::class, 'module_id');
    }
}
