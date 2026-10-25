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
        Schema::create('grammar_lessons', function (Blueprint $table) {
            $table->id();
            $table->string('pattern', 150);
            $table->enum('jlpt_level', ['N5', 'N4', 'N3']);
            $table->text('meaning_en');
            $table->text('meaning_my');
            $table->text('structure');
            $table->text('conjugation_notes')->nullable();
            $table->text('common_mistakes')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('jlpt_level');
            $table->index('sort_order');
        });

        Schema::create('grammar_examples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_lesson_id')->constrained('grammar_lessons')->cascadeOnDelete();
            $table->text('sentence_jp');
            $table->text('sentence_reading')->nullable();
            $table->text('sentence_en');
            $table->text('sentence_my');
            $table->enum('variation_type', ['positive', 'negative', 'past', 'dialogue'])->default('positive');
            $table->timestamps();

            $table->index(['grammar_lesson_id', 'variation_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grammar_examples');
        Schema::dropIfExists('grammar_lessons');
    }
};
