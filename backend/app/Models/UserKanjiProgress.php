<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserKanjiProgress extends Model
{
    use HasFactory;

    protected $table = 'user_kanji_progress';

    protected $fillable = [
        'user_id',
        'kanji_id',
        'status',
        'review_count',
        'next_review_at',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'review_count' => 'integer',
            'next_review_at' => 'datetime',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kanji(): BelongsTo
    {
        return $this->belongsTo(Kanji::class);
    }
}
