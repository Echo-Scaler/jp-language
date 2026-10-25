<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VocabularyExample extends Model
{
    use HasFactory;

    protected $fillable = [
        'vocabulary_id',
        'sentence_jp',
        'sentence_reading',
        'sentence_en',
        'sentence_my',
    ];

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }
}
