<?php

namespace Database\Seeders;

use App\Models\GrammarExample;
use App\Models\GrammarLesson;
use Illuminate\Database\Seeder;

class GrammarSeeder extends Seeder
{
    public function run(): void
    {
        $grammarLessons = [
            [
                'pattern' => '～は～です',
                'jlpt_level' => 'N5',
                'meaning_en' => 'A is B (Topic marker は + Copula です)',
                'meaning_my' => 'A သည် B ဖြစ်ပါသည် (ခေါင်းစဉ်ပြ particle は + ဖြစ်ပါသည် です)',
                'structure' => '[Noun A] は [Noun B] です。',
                'conjugation_notes' => 'Negative: [Noun B] ではありません / じゃありません。Past: [Noun B] でした。',
                'common_mistakes' => 'Do not write は as わ. The topic marker character is written as は but pronounced "wa".',
                'sort_order' => 1,
                'examples' => [
                    [
                        'sentence_jp' => '私は学生です。',
                        'sentence_reading' => 'わたしは がくせいです。',
                        'sentence_en' => 'I am a student.',
                        'sentence_my' => 'ကျွန်တော်သည် ကျောင်းသားတစ်ဦး ဖြစ်ပါသည်။',
                        'variation_type' => 'positive',
                    ],
                    [
                        'sentence_jp' => '彼は先生ではありません。',
                        'sentence_reading' => 'かれは せんせいでは ありません。',
                        'sentence_en' => 'He is not a teacher.',
                        'sentence_my' => 'သူသည် ဆရာတစ်ဦး မဟုတ်ပါ။',
                        'variation_type' => 'negative',
                    ],
                    [
                        'sentence_jp' => '昨日は日曜日でした。',
                        'sentence_reading' => 'きのうは にちようびでした。',
                        'sentence_en' => 'Yesterday was Sunday.',
                        'sentence_my' => 'မနေ့က တနင်္ဂနွေနေ့ ဖြစ်ခဲ့ပါသည်။',
                        'variation_type' => 'past',
                    ],
                ],
            ],
            [
                'pattern' => '～があります / ～がいます',
                'jlpt_level' => 'N5',
                'meaning_en' => 'There is / There are (Existence: あります for inanimate objects, います for animate beings)',
                'meaning_my' => 'ရှိသည် (သက်မဲ့/ပစ္စည်းများအတွက် あります၊ သက်ရှိ/လူ/တိရစ္ဆာန်များအတွက် います)',
                'structure' => '[Location] に [Noun] が あります/います。',
                'conjugation_notes' => 'Negative: ありません / いません。Past: ありました / いました。',
                'common_mistakes' => 'Do not confuse あります (for books, cars, buildings) with います (for people, cats, dogs).',
                'sort_order' => 2,
                'examples' => [
                    [
                        'sentence_jp' => '机の上に本があります。',
                        'sentence_reading' => 'つくえの うえに ほんが あります。',
                        'sentence_en' => 'There is a book on the desk.',
                        'sentence_my' => 'စားပွဲပေါ်မှာ စာအုပ်ရှိပါသည်။',
                        'variation_type' => 'positive',
                    ],
                    [
                        'sentence_jp' => '教室に学生がいます。',
                        'sentence_reading' => 'きょうしつに がくせいが います。',
                        'sentence_en' => 'There are students in the classroom.',
                        'sentence_my' => 'စာသင်ခန်းထဲမှာ ကျောင်းသားများ ရှိပါသည်။',
                        'variation_type' => 'positive',
                    ],
                    [
                        'sentence_jp' => '部屋に誰もいません。',
                        'sentence_reading' => 'へやに だれも いません。',
                        'sentence_en' => 'There is no one in the room.',
                        'sentence_my' => 'အခန်းထဲမှာ ဘယ်သူမှ မရှိပါ။',
                        'variation_type' => 'negative',
                    ],
                ],
            ],
            [
                'pattern' => '～てください',
                'jlpt_level' => 'N5',
                'meaning_en' => 'Please do something (Polite request using Verb Te-form)',
                'meaning_my' => 'ကျေးဇူးပြု၍ ... လုပ်ပေးပါ (ယဉ်ကျေးသော တောင်းဆိုမှု Verb Te-form)',
                'structure' => '[Verb Te-form] + ください。',
                'conjugation_notes' => 'Group 1: 書く -> 書いてください / 飲む -> 飲んでください. Group 2: 食べる -> 食べてください. Group 3: する -> してください / 来る -> 来てください。',
                'common_mistakes' => 'Do not use with superiors for orders; it is a request, not for demanding actions from higher-ranking persons.',
                'sort_order' => 3,
                'examples' => [
                    [
                        'sentence_jp' => '日本語で話してください。',
                        'sentence_reading' => 'にほんごで はなしてください。',
                        'sentence_en' => 'Please speak in Japanese.',
                        'sentence_my' => 'ကျေးဇူးပြု၍ ဂျပန်လို ပြောပေးပါ။',
                        'variation_type' => 'positive',
                    ],
                    [
                        'sentence_jp' => 'ゆっくり言ってください。',
                        'sentence_reading' => 'ゆっくり いってください。',
                        'sentence_en' => 'Please say it slowly.',
                        'sentence_my' => 'ကျေးဇူးပြု၍ ဖြည်းဖြည်း ပြောပေးပါ။',
                        'variation_type' => 'dialogue',
                    ],
                ],
            ],
            [
                'pattern' => '～たいです',
                'jlpt_level' => 'N5',
                'meaning_en' => 'I want to do something (Expressing speaker desire)',
                'meaning_my' => '... လုပ်ချင်ပါသည် (ပြောသူ၏ ဆန္ဒကို ဖော်ပြခြင်း)',
                'structure' => '[Verb Masu-stem] + たいです。',
                'conjugation_notes' => 'Negative: ～たくないです / ～たくありません。Past: ～たかったです。',
                'common_mistakes' => 'Use only for first-person (I) or asking second-person questions (Do you want to...?). For third persons, use ～たがっています。',
                'sort_order' => 4,
                'examples' => [
                    [
                        'sentence_jp' => '日本へ行きたいです。',
                        'sentence_reading' => 'にほんへ いきたいです。',
                        'sentence_en' => 'I want to go to Japan.',
                        'sentence_my' => 'ဂျပန်နိုင်ငံသို့ သွားချင်ပါသည်။',
                        'variation_type' => 'positive',
                    ],
                    [
                        'sentence_jp' => '今日は何も食べたくないです。',
                        'sentence_reading' => 'きょうは なにも たべたくないです。',
                        'sentence_en' => 'I do not want to eat anything today.',
                        'sentence_my' => 'ဒီနေ့ ဘာမှ မစားချင်ပါ။',
                        'variation_type' => 'negative',
                    ],
                ],
            ],
        ];

        foreach ($grammarLessons as $item) {
            $examples = $item['examples'];
            unset($item['examples']);

            $lesson = GrammarLesson::updateOrCreate(
                ['pattern' => $item['pattern'], 'jlpt_level' => $item['jlpt_level']],
                $item
            );

            foreach ($examples as $example) {
                GrammarExample::updateOrCreate(
                    [
                        'grammar_lesson_id' => $lesson->id,
                        'sentence_jp' => $example['sentence_jp'],
                    ],
                    $example
                );
            }
        }
    }
}
