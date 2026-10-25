<?php

namespace Database\Seeders;

use App\Models\KanaCharacter;
use Illuminate\Database\Seeder;

class KanaSeeder extends Seeder
{
    public function run(): void
    {
        $basicKana = [
            // a-row
            ['a', 'あ', 'ア', 3, 2, 1],
            ['i', 'い', 'イ', 2, 2, 2],
            ['u', 'う', 'ウ', 2, 3, 3],
            ['e', 'え', 'エ', 2, 3, 4],
            ['o', 'お', 'オ', 3, 3, 5],
            // ka-row
            ['ka', 'か', 'カ', 3, 2, 6],
            ['ki', 'き', 'キ', 4, 3, 7],
            ['ku', 'く', 'ク', 1, 2, 8],
            ['ke', 'け', 'ケ', 3, 3, 9],
            ['ko', 'こ', 'コ', 2, 2, 10],
            // sa-row
            ['sa', 'さ', 'サ', 3, 3, 11],
            ['shi', 'し', 'シ', 1, 3, 12],
            ['su', 'す', 'ス', 2, 2, 13],
            ['se', 'せ', 'セ', 3, 2, 14],
            ['so', 'そ', 'ソ', 1, 2, 15],
            // ta-row
            ['ta', 'た', 'タ', 4, 3, 16],
            ['chi', 'ち', 'チ', 2, 3, 17],
            ['tsu', 'つ', 'ツ', 1, 3, 18],
            ['te', 'て', 'テ', 1, 3, 19],
            ['to', 'と', 'ト', 2, 2, 20],
            // na-row
            ['na', 'な', 'ナ', 4, 2, 21],
            ['ni', 'に', 'ニ', 3, 2, 22],
            ['nu', 'ぬ', 'ヌ', 2, 2, 23],
            ['ne', 'ね', 'ネ', 2, 4, 24],
            ['no', 'の', 'ノ', 1, 1, 25],
            // ha-row
            ['ha', 'は', 'ハ', 3, 2, 26],
            ['hi', 'ひ', 'ヒ', 1, 2, 27],
            ['fu', 'ふ', 'フ', 4, 1, 28],
            ['he', 'へ', 'ヘ', 1, 1, 29],
            ['ho', 'ほ', 'ホ', 4, 4, 30],
            // ma-row
            ['ma', 'ま', 'マ', 3, 2, 31],
            ['mi', 'み', 'ミ', 2, 3, 32],
            ['mu', 'む', 'ム', 3, 2, 33],
            ['me', 'め', 'メ', 2, 2, 34],
            ['mo', 'も', 'モ', 3, 3, 35],
            // ya-row
            ['ya', 'や', 'ヤ', 3, 2, 36],
            ['yu', 'ゆ', 'ユ', 2, 2, 37],
            ['yo', 'よ', 'ヨ', 2, 3, 38],
            // ra-row
            ['ra', 'ら', 'ラ', 2, 2, 39],
            ['ri', 'り', 'リ', 2, 2, 40],
            ['ru', 'る', 'ル', 1, 2, 41],
            ['re', 'れ', 'レ', 2, 1, 42],
            ['ro', 'ろ', 'ロ', 1, 3, 43],
            // wa-row & n
            ['wa', 'わ', 'ワ', 2, 2, 44],
            ['wo', 'を', 'ヲ', 3, 3, 45],
            ['n', 'ん', 'ン', 1, 2, 46],
        ];

        foreach ($basicKana as [$romaji, $hiraganaChar, $katakanaChar, $hStrokes, $kStrokes, $order]) {
            KanaCharacter::updateOrCreate(
                ['character_type' => 'hiragana', 'character' => $hiraganaChar],
                [
                    'romaji' => $romaji,
                    'stroke_count' => $hStrokes,
                    'audio_url' => "/audio/kana/h_{$romaji}.mp3",
                    'sort_order' => $order,
                ]
            );

            KanaCharacter::updateOrCreate(
                ['character_type' => 'katakana', 'character' => $katakanaChar],
                [
                    'romaji' => $romaji,
                    'stroke_count' => $kStrokes,
                    'audio_url' => "/audio/kana/k_{$romaji}.mp3",
                    'sort_order' => $order,
                ]
            );
        }
    }
}
