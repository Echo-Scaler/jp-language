<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KanjiExample extends Model
{
    use HasFactory;

    protected $fillable = [
        'kanji_id',
        'word',
        'reading',
        'meaning_en',
        'meaning_my',
    ];

    public function kanji(): BelongsTo
    {
        return $this->belongsTo(Kanji::class);
    }
}
