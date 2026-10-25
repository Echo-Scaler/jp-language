<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KanjiReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'kanji_id',
        'reading_type',
        'reading',
        'romaji',
    ];

    public function kanji(): BelongsTo
    {
        return $this->belongsTo(Kanji::class);
    }
}
