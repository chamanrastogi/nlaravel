<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'topic_id',
        'que_type_id',
        'image',
        'marks',
        'negative_marks',
        'correct_option',
        'shuffle_options',
        'difficulty',
        'status',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'negative_marks' => 'decimal:2',
        'correct_option' => 'integer',
        'shuffle_options' => 'boolean',
        'status' => 'boolean',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function queType(): BelongsTo
    {
        return $this->belongsTo(QueType::class, 'que_type_id');
    }

    public function userAnswers(): HasMany
    {
        return $this->hasMany(UserAnswer::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(QuestionTranslation::class);
    }

    public function getQuestionTextAttribute(): string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('question_text')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('question_text')
            ?? '';
    }

    public function getOption1Attribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('option_1')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('option_1');
    }

    // Similarly for option2, option3, option4, option5, solution, hint
    public function getOption2Attribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('option_2')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('option_2');
    }

    public function getOption3Attribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('option_3')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('option_3');
    }

    public function getOption4Attribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('option_4')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('option_4');
    }

    public function getOption5Attribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('option_5')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('option_5');
    }

    public function getSolutionAttribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('solution')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('solution');
    }

    public function getHintAttribute(): ?string
    {
        return $this->translations()->where('locale', app()->getLocale())->value('hint')
            ?? $this->translations()->where('locale', config('app.fallback_locale', 'en'))->value('hint');
    }
}
