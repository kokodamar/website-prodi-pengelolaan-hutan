<?php

namespace App\Helpers;

class ProfanityFilter
{
    private static $badWords = [
        'anjing', 'babi', 'bangsat', 'brengsek', 'goblok', 'idiot', 'kampret', 'kontol', 'memek', 'ngentot', 'perek', 'setan', 'sialan', 'tai', 'tolol', 'fuck', 'shit', 'damn', 'bitch', 'asshole'
    ];

    public static function containsProfanity($text)
    {
        $text = strtolower($text);
        foreach (self::$badWords as $word) {
            if (strpos($text, $word) !== false) {
                return true;
            }
        }
        return false;
    }

    public static function filter($text)
    {
        $text = strtolower($text);
        foreach (self::$badWords as $word) {
            $replacement = str_repeat('*', strlen($word));
            $text = str_replace($word, $replacement, $text);
        }
        return $text;
    }
}
