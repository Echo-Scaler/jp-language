<?php

namespace Database\Seeders;

use App\Models\Vocabulary;
use App\Models\VocabularyExample;
use Illuminate\Database\Seeder;

class VocabularySeeder extends Seeder
{
    public function run(): void
    {
        $vocabularies = [
            [
                'word' => '食べる',
                'reading' => 'たべる',
                'romaji' => 'taberu',
                'meaning_en' => 'To eat',
                'meaning_my' => 'စားသည်',
                'part_of_speech' => 'verb (Ichidan)',
                'jlpt_level' => 'N5',
                'category' => 'daily_action',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/taberu.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '私は毎日ご飯を食べます。',
                        'sentence_reading' => 'わたしは まいにち ごはんを たべます。',
                        'sentence_en' => 'I eat rice every day.',
                        'sentence_my' => 'ကျွန်တော် နေ့တိုင်း ထမင်းစားပါတယ်။',
                    ],
                    [
                        'sentence_jp' => '朝ごはんを食べましたか。',
                        'sentence_reading' => 'あさごはんを たべましたか。',
                        'sentence_en' => 'Did you eat breakfast?',
                        'sentence_my' => 'မနက်စာ စားပြီးပြီလား။',
                    ],
                ],
            ],
            [
                'word' => '飲む',
                'reading' => 'のむ',
                'romaji' => 'nomu',
                'meaning_en' => 'To drink',
                'meaning_my' => 'သောက်သည်',
                'part_of_speech' => 'verb (Godan)',
                'jlpt_level' => 'N5',
                'category' => 'daily_action',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/nomu.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '冷たい水を飲みます。',
                        'sentence_reading' => 'つめたい みずを のみます。',
                        'sentence_en' => 'I drink cold water.',
                        'sentence_my' => 'ရေအေး သောက်ပါတယ်။',
                    ],
                ],
            ],
            [
                'word' => '行く',
                'reading' => 'いく',
                'romaji' => 'iku',
                'meaning_en' => 'To go',
                'meaning_my' => 'သွားသည်',
                'part_of_speech' => 'verb (Godan)',
                'jlpt_level' => 'N5',
                'category' => 'movement',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/iku.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '明日学校へ行きます。',
                        'sentence_reading' => 'あした がっこうへ いきます。',
                        'sentence_en' => 'I will go to school tomorrow.',
                        'sentence_my' => 'မနက်ဖြန် ကျောင်းကို သွားပါမယ်။',
                    ],
                ],
            ],
            [
                'word' => '来る',
                'reading' => 'くる',
                'romaji' => 'kuru',
                'meaning_en' => 'To come',
                'meaning_my' => 'လာသည်',
                'part_of_speech' => 'verb (Irregular)',
                'jlpt_level' => 'N5',
                'category' => 'movement',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/kuru.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '友達が私の家に来ます。',
                        'sentence_reading' => 'ともだちが わたしの いえに きます。',
                        'sentence_en' => 'My friend will come to my house.',
                        'sentence_my' => 'သူငယ်ချင်း ကျွန်တော့်အိမ်ကို လာပါမယ်။',
                    ],
                ],
            ],
            [
                'word' => '本',
                'reading' => 'ほん',
                'romaji' => 'hon',
                'meaning_en' => 'Book',
                'meaning_my' => 'စာအုပ်',
                'part_of_speech' => 'noun',
                'jlpt_level' => 'N5',
                'category' => 'objects',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/hon.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '日本語の本を読みます。',
                        'sentence_reading' => 'にほんごの ほんを よみます。',
                        'sentence_en' => 'I read a Japanese book.',
                        'sentence_my' => 'ဂျပန်စာအုပ် ဖတ်ပါတယ်။',
                    ],
                ],
            ],
            [
                'word' => '水',
                'reading' => 'みず',
                'romaji' => 'mizu',
                'meaning_en' => 'Water',
                'meaning_my' => 'ရေ',
                'part_of_speech' => 'noun',
                'jlpt_level' => 'N5',
                'category' => 'food_drink',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/mizu.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '水を一杯ください。',
                        'sentence_reading' => 'みずを いっぱいく ださい。',
                        'sentence_en' => 'Please give me a cup of water.',
                        'sentence_my' => 'ရေတစ်ခွက် ပေးပါ။',
                    ],
                ],
            ],
            [
                'word' => '先生',
                'reading' => 'せんせい',
                'romaji' => 'sensei',
                'meaning_en' => 'Teacher / Doctor',
                'meaning_my' => 'ဆရာ / ဆရာမ',
                'part_of_speech' => 'noun',
                'jlpt_level' => 'N5',
                'category' => 'people',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/sensei.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '田中先生はとても優しいです。',
                        'sentence_reading' => 'たなかせんせいは とても やさしいです。',
                        'sentence_en' => 'Teacher Tanaka is very kind.',
                        'sentence_my' => 'ဆရာမ တာနာကာသည် အလွန် သဘောကောင်းပါသည်။',
                    ],
                ],
            ],
            [
                'word' => '学生',
                'reading' => 'がくせい',
                'romaji' => 'gakusei',
                'meaning_en' => 'Student',
                'meaning_my' => 'ကျောင်းသား / ကျောင်းသူ',
                'part_of_speech' => 'noun',
                'jlpt_level' => 'N5',
                'category' => 'people',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/gakusei.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '私は日本語学校の学生です。',
                        'sentence_reading' => 'わたしは にほんごがっこうの がくせいです。',
                        'sentence_en' => 'I am a student at a Japanese language school.',
                        'sentence_my' => 'ကျွန်တော်က ဂျပန်ဘာသာစကားကျောင်းမှ ကျောင်းသားတစ်ဦး ဖြစ်ပါတယ်။',
                    ],
                ],
            ],
            [
                'word' => '大きい',
                'reading' => 'おおきい',
                'romaji' => 'ookii',
                'meaning_en' => 'Big / Large',
                'meaning_my' => 'ကြီးသော',
                'part_of_speech' => 'i-adjective',
                'jlpt_level' => 'N5',
                'category' => 'adjectives',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/ookii.mp3',
                'examples' => [
                    [
                        'sentence_jp' => 'この犬はとても大きいです。',
                        'sentence_reading' => 'この いぬは とても おおきいです。',
                        'sentence_en' => 'This dog is very big.',
                        'sentence_my' => 'ဒီခွေးက အရမ်း ကြီးပါတယ်။',
                    ],
                ],
            ],
            [
                'word' => '小さい',
                'reading' => 'ちいさい',
                'romaji' => 'chiisai',
                'meaning_en' => 'Small / Little',
                'meaning_my' => 'သေးငယ်သော',
                'part_of_speech' => 'i-adjective',
                'jlpt_level' => 'N5',
                'category' => 'adjectives',
                'difficulty' => 1,
                'audio_url' => '/audio/vocab/chiisai.mp3',
                'examples' => [
                    [
                        'sentence_jp' => '小さい部屋に住んでいます。',
                        'sentence_reading' => 'ちいさい へやに すんでいます。',
                        'sentence_en' => 'I live in a small room.',
                        'sentence_my' => 'အခန်းငယ်လေးတစ်ခုမှာ နေထိုင်ပါတယ်။',
                    ],
                ],
            ],
        ];

        foreach ($vocabularies as $item) {
            $examples = $item['examples'];
            unset($item['examples']);

            $vocab = Vocabulary::updateOrCreate(
                ['word' => $item['word'], 'jlpt_level' => $item['jlpt_level']],
                $item
            );

            foreach ($examples as $example) {
                VocabularyExample::updateOrCreate(
                    [
                        'vocabulary_id' => $vocab->id,
                        'sentence_jp' => $example['sentence_jp'],
                    ],
                    $example
                );
            }
        }
    }
}
