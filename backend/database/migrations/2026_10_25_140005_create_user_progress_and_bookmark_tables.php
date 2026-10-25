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
        Schema::create('user_vocabulary_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->enum('status', ['new', 'learning', 'difficult', 'mastered'])->default('new');
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamp('next_review_at')->nullable();
            $table->timestamp('last_reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'vocabulary_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('user_kanji_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kanji_id')->constrained('kanji')->cascadeOnDelete();
            $table->enum('status', ['new', 'learning', 'difficult', 'mastered'])->default('new');
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamp('next_review_at')->nullable();
            $table->timestamp('last_reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kanji_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('user_grammar_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('grammar_lesson_id')->constrained('grammar_lessons')->cascadeOnDelete();
            $table->enum('status', ['new', 'learning', 'mastered'])->default('new');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'grammar_lesson_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('bookmarkable_type', 100);
            $table->unsignedBigInteger('bookmarkable_id');
            $table->timestamps();

            $table->unique(['user_id', 'bookmarkable_type', 'bookmarkable_id']);
            $table->index(['bookmarkable_type', 'bookmarkable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
        Schema::dropIfExists('user_grammar_progress');
        Schema::dropIfExists('user_kanji_progress');
        Schema::dropIfExists('user_vocabulary_progress');
    }
};
