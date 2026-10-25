<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jlpt_target_level',
        'daily_goal_minutes',
        'learning_streak_days',
        'last_study_date',
    ];

    protected function casts(): array
    {
        return [
            'daily_goal_minutes' => 'integer',
            'learning_streak_days' => 'integer',
            'last_study_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
