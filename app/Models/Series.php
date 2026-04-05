<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Series extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'slug',
        'price',
        'is_free',
        'sale_price',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_free' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'status' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(SeriesTranslation::class);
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

    public function getShortDescriptionAttribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('short_description')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('short_description');
    }
}
