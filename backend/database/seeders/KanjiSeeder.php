<?php

namespace Database\Seeders;

use App\Models\Kanji;
use App\Models\KanjiExample;
use App\Models\KanjiReading;
use Illuminate\Database\Seeder;

class KanjiSeeder extends Seeder
{
    public function run(): void
    {
        $kanjis = [
            [
                'character' => '日',
                'meaning_en' => 'Day, Sun, Japan',
                'meaning_my' => 'နေ့ / နေ / ဂျပန်',
                'stroke_count' => 4,
                'radical' => '日',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'A picture of the sun in the sky with a line across it.',
                'stroke_order_svg_url' => '/svg/kanji/065e5.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'ニチ, ジツ', 'romaji' => 'nichi, jitsu'],
                    ['reading_type' => 'kunyomi', 'reading' => 'ひ, -び, -か', 'romaji' => 'hi, -bi, -ka'],
                ],
                'examples' => [
                    ['word' => '日本', 'reading' => 'にほん', 'meaning_en' => 'Japan', 'meaning_my' => 'ဂျပန်နိုင်ငံ'],
                    ['word' => '日曜日', 'reading' => 'にちようび', 'meaning_en' => 'Sunday', 'meaning_my' => 'တနင်္ဂနွေနေ့'],
                    ['word' => '毎日', 'reading' => 'まいにち', 'meaning_en' => 'Every day', 'meaning_my' => 'နေ့တိုင်း'],
                ],
            ],
            [
                'character' => '月',
                'meaning_en' => 'Month, Moon',
                'meaning_my' => 'လ / လမင်း',
                'stroke_count' => 4,
                'radical' => '月',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'A crescent moon with clouds crossing in front.',
                'stroke_order_svg_url' => '/svg/kanji/06708.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'ゲツ, ガツ', 'romaji' => 'getsu, gatsu'],
                    ['reading_type' => 'kunyomi', 'reading' => 'つき', 'romaji' => 'tsuki'],
                ],
                'examples' => [
                    ['word' => '月曜日', 'reading' => 'げつようび', 'meaning_en' => 'Monday', 'meaning_my' => 'တနင်္လာနေ့'],
                    ['word' => '一月', 'reading' => 'いちがつ', 'meaning_en' => 'January', 'meaning_my' => 'ဇန်နဝါရီလ'],
                    ['word' => '今月', 'reading' => 'こんげつ', 'meaning_en' => 'This month', 'meaning_my' => 'ဒီလ'],
                ],
            ],
            [
                'character' => '火',
                'meaning_en' => 'Fire',
                'meaning_my' => 'မီး',
                'stroke_count' => 4,
                'radical' => '火',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'Flames shooting up into the air.',
                'stroke_order_svg_url' => '/svg/kanji/0706b.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'カ', 'romaji' => 'ka'],
                    ['reading_type' => 'kunyomi', 'reading' => 'ひ, ほ-', 'romaji' => 'hi, ho-'],
                ],
                'examples' => [
                    ['word' => '火曜日', 'reading' => 'かようび', 'meaning_en' => 'Tuesday', 'meaning_my' => 'အင်္ဂါနေ့'],
                    ['word' => '火事', 'reading' => 'かじ', 'meaning_en' => 'Fire (conflagration)', 'meaning_my' => 'မီးလောင်မှု'],
                ],
            ],
            [
                'character' => '水',
                'meaning_en' => 'Water',
                'meaning_my' => 'ရေ',
                'stroke_count' => 4,
                'radical' => '水',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'Water drops splashing outward from a stream.',
                'stroke_order_svg_url' => '/svg/kanji/06c34.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'スイ', 'romaji' => 'sui'],
                    ['reading_type' => 'kunyomi', 'reading' => 'みず', 'romaji' => 'mizu'],
                ],
                'examples' => [
                    ['word' => '水曜日', 'reading' => 'すいようび', 'meaning_en' => 'Wednesday', 'meaning_my' => 'ဗုဒ္ဓဟူးနေ့'],
                    ['word' => '水泳', 'reading' => 'すいえい', 'meaning_en' => 'Swimming', 'meaning_my' => 'ရေကူးခြင်း'],
                ],
            ],
            [
                'character' => '木',
                'meaning_en' => 'Tree, Wood',
                'meaning_my' => 'သစ်ပင် / သစ်သား',
                'stroke_count' => 4,
                'radical' => '木',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'A trunk with branches spreading above and roots below.',
                'stroke_order_svg_url' => '/svg/kanji/06728.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'ボク, モク', 'romaji' => 'boku, moku'],
                    ['reading_type' => 'kunyomi', 'reading' => 'き, こ-', 'romaji' => 'ki, ko-'],
                ],
                'examples' => [
                    ['word' => '木曜日', 'reading' => 'もくようび', 'meaning_en' => 'Thursday', 'meaning_my' => 'ကြာသပတေးနေ့'],
                    ['word' => '木', 'reading' => 'き', 'meaning_en' => 'Tree', 'meaning_my' => 'သစ်ပင်'],
                ],
            ],
            [
                'character' => '金',
                'meaning_en' => 'Gold, Money, Metal',
                'meaning_my' => 'ရွှေ / ပိုက်ဆံ / သတ္တု',
                'stroke_count' => 8,
                'radical' => '金',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'Gold nuggets mined under the mountain roof.',
                'stroke_order_svg_url' => '/svg/kanji/091d1.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'キン, コン', 'romaji' => 'kin, kon'],
                    ['reading_type' => 'kunyomi', 'reading' => 'かね, かな-', 'romaji' => 'kane, kana-'],
                ],
                'examples' => [
                    ['word' => '金曜日', 'reading' => 'きんようび', 'meaning_en' => 'Friday', 'meaning_my' => 'သောကြာနေ့'],
                    ['word' => 'お金', 'reading' => 'おかね', 'meaning_en' => 'Money', 'meaning_my' => 'ငွေကြေး / ပိုက်ဆံ'],
                ],
            ],
            [
                'character' => '土',
                'meaning_en' => 'Soil, Earth, Ground',
                'meaning_my' => 'မြေကြီး / မြေဆီလွှာ',
                'stroke_count' => 3,
                'radical' => '土',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'A sprout growing from the earth line.',
                'stroke_order_svg_url' => '/svg/kanji/0571f.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'ド, ト', 'romaji' => 'do, to'],
                    ['reading_type' => 'kunyomi', 'reading' => 'つち', 'romaji' => 'tsuchi'],
                ],
                'examples' => [
                    ['word' => '土曜日', 'reading' => 'どようび', 'meaning_en' => 'Saturday', 'meaning_my' => 'စနေနေ့'],
                    ['word' => '土地', 'reading' => 'とち', 'meaning_en' => 'Land / Plot', 'meaning_my' => 'မြေကွက်'],
                ],
            ],
            [
                'character' => '人',
                'meaning_en' => 'Person, Human',
                'meaning_my' => 'လူ / လူသား',
                'stroke_count' => 2,
                'radical' => '人',
                'jlpt_level' => 'N5',
                'mnemonic_tip' => 'A person standing on two legs.',
                'stroke_order_svg_url' => '/svg/kanji/04eba.svg',
                'readings' => [
                    ['reading_type' => 'onyomi', 'reading' => 'ジン, ニン', 'romaji' => 'jin, nin'],
                    ['reading_type' => 'kunyomi', 'reading' => 'ひと, -り, -と', 'romaji' => 'hito, -ri, -to'],
                ],
                'examples' => [
                    ['word' => '日本人', 'reading' => 'にほんじん', 'meaning_en' => 'Japanese person', 'meaning_my' => 'ဂျပန်လူမျိုး'],
                    ['word' => '三人', 'reading' => 'さんにん', 'meaning_en' => 'Three people', 'meaning_my' => 'လူ ၃ ယောက်'],
                    ['word' => '大人', 'reading' => 'おとな', 'meaning_en' => 'Adult', 'meaning_my' => 'လူကြီး'],
                ],
            ],
        ];

        foreach ($kanjis as $item) {
            $readings = $item['readings'];
            $examples = $item['examples'];
            unset($item['readings'], $item['examples']);

            $kanji = Kanji::updateOrCreate(
                ['character' => $item['character']],
                $item
            );

            foreach ($readings as $reading) {
                KanjiReading::updateOrCreate(
                    [
                        'kanji_id' => $kanji->id,
                        'reading_type' => $reading['reading_type'],
                        'reading' => $reading['reading'],
                    ],
                    $reading
                );
            }

            foreach ($examples as $example) {
                KanjiExample::updateOrCreate(
                    [
                        'kanji_id' => $kanji->id,
                        'word' => $example['word'],
                    ],
                    $example
                );
            }
        }
    }
}
