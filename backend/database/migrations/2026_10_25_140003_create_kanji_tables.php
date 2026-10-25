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
        Schema::create('kanji', function (Blueprint $table) {
            $table->id();
            $table->string('character', 10)->unique();
            $table->string('meaning_en', 255);
            $table->string('meaning_my', 255);
            $table->unsignedTinyInteger('stroke_count');
            $table->string('radical', 10)->nullable();
            $table->enum('jlpt_level', ['N5', 'N4', 'N3']);
            $table->text('mnemonic_tip')->nullable();
            $table->string('stroke_order_svg_url', 255)->nullable();
            $table->timestamps();

            $table->index('jlpt_level');
        });

        Schema::create('kanji_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kanji_id')->constrained('kanji')->cascadeOnDelete();
            $table->enum('reading_type', ['onyomi', 'kunyomi']);
            $table->string('reading', 50);
            $table->string('romaji', 50);
            $table->timestamps();

            $table->index(['kanji_id', 'reading_type']);
        });

        Schema::create('kanji_examples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kanji_id')->constrained('kanji')->cascadeOnDelete();
            $table->string('word', 100);
            $table->string('reading', 100);
            $table->string('meaning_en', 255);
            $table->string('meaning_my', 255);
            $table->timestamps();

            $table->index('kanji_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kanji_examples');
        Schema::dropIfExists('kanji_readings');
        Schema::dropIfExists('kanji');
    }
};
