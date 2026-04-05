<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function getNameAttribute(): string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('name')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('name')
            ?? '';
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('description')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('description');
    }
}
