<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'learner@example.com'],
            [
                'name' => 'Demo Learner',
                'password' => bcrypt('Password123!'),
            ]
        );

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'jlpt_target_level' => 'N5',
                'daily_goal_minutes' => 20,
                'learning_streak_days' => 5,
                'last_study_date' => now()->toDateString(),
            ]
        );

        $this->call([
            KanaSeeder::class,
            VocabularySeeder::class,
            KanjiSeeder::class,
            GrammarSeeder::class,
        ]);
    }
}
