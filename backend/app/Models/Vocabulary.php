<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vocabulary extends Model
{
    use HasFactory;

    protected $table = 'vocabulary';

    protected $fillable = [
        'word',
        'reading',
        'romaji',
        'meaning_en',
        'meaning_my',
        'part_of_speech',
        'jlpt_level',
        'category',
        'difficulty',
        'audio_url',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => 'integer',
        ];
    }

    public function examples(): HasMany
    {
        return $this->hasMany(VocabularyExample::class);
    }
}
