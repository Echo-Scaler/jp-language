<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrammarExample extends Model
{
    use HasFactory;

    protected $fillable = [
        'grammar_lesson_id',
        'sentence_jp',
        'sentence_reading',
        'sentence_en',
        'sentence_my',
        'variation_type',
    ];

    public function grammarLesson(): BelongsTo
    {
        return $this->belongsTo(GrammarLesson::class);
    }
}
