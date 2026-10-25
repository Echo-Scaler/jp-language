<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jlpt_target_level', ['N5', 'N4', 'N3'])->default('N5');
            $table->unsignedInteger('daily_goal_minutes')->default(15);
            $table->unsignedInteger('learning_streak_days')->default(0);
            $table->date('last_study_date')->nullable();
            $table->timestamps();

            $table->index('jlpt_target_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
