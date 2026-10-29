<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'profile' => [
                'jlpt_target_level' => $this->profile?->jlpt_target_level ?? 'N5',
                'daily_goal_minutes' => $this->profile?->daily_goal_minutes ?? 15,
                'learning_streak_days' => $this->profile?->learning_streak_days ?? 0,
                'last_study_date' => $this->profile?->last_study_date?->toDateString(),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
