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
        Schema::create('vocabulary', function (Blueprint $table) {
            $table->id();
            $table->string('word', 100);
            $table->string('reading', 100);
            $table->string('romaji', 100)->nullable();
            $table->text('meaning_en');
            $table->text('meaning_my');
            $table->string('part_of_speech', 50);
            $table->enum('jlpt_level', ['N5', 'N4', 'N3']);
            $table->string('category', 50);
            $table->unsignedTinyInteger('difficulty')->default(1);
            $table->string('audio_url', 255)->nullable();
            $table->timestamps();

            $table->index('jlpt_level');
            $table->index('category');
            $table->index(['jlpt_level', 'category']);
        });

        Schema::create('vocabulary_examples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->text('sentence_jp');
            $table->text('sentence_reading')->nullable();
            $table->text('sentence_en');
            $table->text('sentence_my');
            $table->timestamps();

            $table->index('vocabulary_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vocabulary_examples');
        Schema::dropIfExists('vocabulary');
    }
};
