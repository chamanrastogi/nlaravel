<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeriesTranslation extends Model
{
    protected $fillable = [
        'series_id',
        'locale',
        'name',
        'description',
        'short_description',
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }
}
