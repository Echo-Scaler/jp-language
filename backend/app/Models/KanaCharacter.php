<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KanaCharacter extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_type',
        'romaji',
        'character',
        'stroke_count',
        'audio_url',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'stroke_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
