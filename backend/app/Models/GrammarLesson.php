<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrammarLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'pattern',
        'jlpt_level',
        'meaning_en',
        'meaning_my',
        'structure',
        'conjugation_notes',
        'common_mistakes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function examples(): HasMany
    {
        return $this->hasMany(GrammarExample::class);
    }
}
