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
        Schema::create('kana_characters', function (Blueprint $table) {
            $table->id();
            $table->enum('character_type', ['hiragana', 'katakana']);
            $table->string('romaji', 10);
            $table->string('character', 10);
            $table->unsignedTinyInteger('stroke_count')->default(1);
            $table->string('audio_url', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('character_type');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kana_characters');
    }
};
