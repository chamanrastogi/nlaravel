<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'slug',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function series(): HasMany
    {
        return $this->hasMany(Series::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CourseTranslation::class);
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
