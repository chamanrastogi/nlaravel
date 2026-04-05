<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'series_id',
        'slug',
        'duration_minutes',
        'starts_at',
        'ends_at',
        'passing_marks',
        'total_questions',
        'calculator',
        'show_result',
        'show_solution',
        'shuffle_questions',
        'status',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'passing_marks' => 'decimal:2',
        'total_questions' => 'integer',
        'calculator' => 'boolean',
        'show_result' => 'boolean',
        'show_solution' => 'boolean',
        'shuffle_questions' => 'boolean',
        'status' => 'boolean',
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function userAttempts(): HasMany
    {
        return $this->hasMany(UserAttempt::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TopicTranslation::class);
    }

    public function getNameAttribute(): string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('name')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('name')
            ?? '';
    }

    public function getInstructionsAttribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('instructions')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('instructions');
    }
}
