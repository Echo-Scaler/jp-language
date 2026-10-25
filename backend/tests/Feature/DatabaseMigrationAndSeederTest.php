<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\GrammarLesson;
use App\Models\KanaCharacter;
use App\Models\Kanji;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserVocabularyProgress;
use App\Models\Vocabulary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseMigrationAndSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_and_user_profile_relationship_and_data(): void
    {
        $user = User::where('email', 'learner@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->profile);
        $this->assertSame('N5', $user->profile->jlpt_target_level);
        $this->assertSame(20, $user->profile->daily_goal_minutes);
    }

    public function test_kana_characters_are_populated_for_hiragana_and_katakana(): void
    {
        $hiraganaCount = KanaCharacter::where('character_type', 'hiragana')->count();
        $katakanaCount = KanaCharacter::where('character_type', 'katakana')->count();

        $this->assertSame(46, $hiraganaCount);
        $this->assertSame(46, $katakanaCount);

        $char = KanaCharacter::where('character_type', 'hiragana')->where('romaji', 'a')->first();
        $this->assertNotNull($char);
        $this->assertSame('あ', $char->character);
    }

    public function test_vocabulary_and_examples_relationship(): void
    {
        $vocab = Vocabulary::where('word', '食べる')->first();
        $this->assertNotNull($vocab);
        $this->assertSame('たべる', $vocab->reading);
        $this->assertSame('To eat', $vocab->meaning_en);
        $this->assertSame('စားသည်', $vocab->meaning_my);
        $this->assertSame('N5', $vocab->jlpt_level);

        $this->assertGreaterThanOrEqual(1, $vocab->examples->count());
        $this->assertStringContainsString('ご飯を食べます', $vocab->examples->first()->sentence_jp);
    }

    public function test_kanji_readings_and_examples_relationship(): void
    {
        $kanji = Kanji::where('character', '日')->first();
        $this->assertNotNull($kanji);
        $this->assertSame('Day, Sun, Japan', $kanji->meaning_en);
        $this->assertSame('နေ့ / နေ / ဂျပန်', $kanji->meaning_my);
        $this->assertSame(4, $kanji->stroke_count);

        $this->assertGreaterThanOrEqual(2, $kanji->readings->count());
        $this->assertGreaterThanOrEqual(1, $kanji->examples->count());
    }

    public function test_grammar_lessons_and_examples_relationship(): void
    {
        $grammar = GrammarLesson::where('pattern', '～は～です')->first();
        $this->assertNotNull($grammar);
        $this->assertSame('N5', $grammar->jlpt_level);
        $this->assertStringContainsString('Topic marker', $grammar->meaning_en);
        $this->assertStringContainsString('ခေါင်းစဉ်ပြ', $grammar->meaning_my);

        $this->assertGreaterThanOrEqual(1, $grammar->examples->count());
        $this->assertTrue($grammar->examples->contains('variation_type', 'positive'));
        $this->assertTrue($grammar->examples->contains('variation_type', 'negative'));
    }

    public function test_user_progress_and_bookmarks_cascade_on_delete(): void
    {
        $user = User::factory()->create();
        $vocab = Vocabulary::first();

        $progress = UserVocabularyProgress::create([
            'user_id' => $user->id,
            'vocabulary_id' => $vocab->id,
            'status' => 'learning',
            'review_count' => 1,
            'next_review_at' => now()->addDay(),
        ]);

        $bookmark = Bookmark::create([
            'user_id' => $user->id,
            'bookmarkable_type' => Vocabulary::class,
            'bookmarkable_id' => $vocab->id,
        ]);

        $this->assertDatabaseHas('user_vocabulary_progress', ['id' => $progress->id]);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id]);

        $user->delete();

        $this->assertDatabaseMissing('user_vocabulary_progress', ['id' => $progress->id]);
        $this->assertDatabaseMissing('bookmarks', ['id' => $bookmark->id]);
    }
}
