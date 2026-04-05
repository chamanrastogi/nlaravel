<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionTranslation extends Model
{
    protected $fillable = [
        'question_id',
        'locale',
        'question_text',
        'option_1',
        'option_2',
        'option_3',
        'option_4',
        'option_5',
        'solution',
        'hint',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
