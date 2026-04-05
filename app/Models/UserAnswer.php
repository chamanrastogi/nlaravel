<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAnswer extends Model
{
    protected $fillable = [
        'user_attempt_id',
        'question_id',
        'selected_option',
        'is_correct',
        'is_skipped',
        'marks_awarded',
        'answered_at',
    ];

    protected $casts = [
        'selected_option' => 'integer',
        'is_correct' => 'boolean',
        'is_skipped' => 'boolean',
        'marks_awarded' => 'decimal:2',
        'answered_at' => 'datetime',
    ];

    public function userAttempt(): BelongsTo
    {
        return $this->belongsTo(UserAttempt::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
