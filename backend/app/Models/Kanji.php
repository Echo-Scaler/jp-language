<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kanji extends Model
{
    use HasFactory;

    protected $table = 'kanji';

    protected $fillable = [
        'character',
        'meaning_en',
        'meaning_my',
        'stroke_count',
        'radical',
        'jlpt_level',
        'mnemonic_tip',
        'stroke_order_svg_url',
    ];

    protected function casts(): array
    {
        return [
            'stroke_count' => 'integer',
        ];
    }

    public function readings(): HasMany
    {
        return $this->hasMany(KanjiReading::class);
    }

    public function examples(): HasMany
    {
        return $this->hasMany(KanjiExample::class);
    }
}
