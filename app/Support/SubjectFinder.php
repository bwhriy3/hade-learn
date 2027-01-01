<?php

namespace App\Support;

use App\Models\Subject;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Finds the subjects a visitor means by a typed text. The text may be in any site language,
 * whatever language is selected ("math", "matematik", "математика"), and may have a small typo.
 */
class SubjectFinder
{
    /** Other words people use for a subject, besides its translated names. */
    private const ALIASES = [
        'Mathematics' => ['maths', 'geometry', 'geometri', 'algebra', 'cebir', 'геометрия'],
    ];

    /** @return Collection<int, Subject> */
    public static function find(string $text): Collection
    {
        $words = self::words($text);

        // Very short words ("in", "ve") are only used when nothing else was typed.
        if (count($words) > 1) {
            $words = array_filter($words, fn ($word) => strlen($word) > 2);
        }

        $subjects = Subject::where('is_active', true)->get();
        $found = collect();

        foreach ($words as $word) {
            $matches = $subjects->filter(fn ($subject) => self::matches($word, $subject, 0));

            if ($matches->isEmpty() && strlen($word) >= 4) {
                $matches = $subjects->filter(fn ($subject) => self::matches($word, $subject, strlen($word) >= 9 ? 2 : 1));
            }

            $found = $found->merge($matches);
        }

        return $found->unique('id')->values();
    }

    /** Compares the word with the beginning of each name, so "mat" and "math" are enough. */
    private static function matches(string $word, Subject $subject, int $typos): bool
    {
        if (strlen($word) < 2) {
            return false;
        }

        foreach (self::names($subject) as $name) {
            if (levenshtein($word, substr($name, 0, strlen($word))) <= $typos) {
                return true;
            }
        }

        return false;
    }

    /** @return list<string> */
    private static function names(Subject $subject): array
    {
        $names = [$subject->name, ...(self::ALIASES[$subject->name] ?? [])];

        foreach (array_keys(config('app.locales')) as $locale) {
            $names[] = __($subject->name, [], $locale);
        }

        // Only the first word: "Английский язык" is found by "английский", not by "язык".
        return array_filter(array_map(fn ($name) => self::words($name)[0] ?? null, $names));
    }

    /** Lower case Latin letters only, so "Türkçe", "turkce" and "TÜRKÇE" are the same. */
    private static function words(string $text): array
    {
        return preg_split('/[^a-z0-9]+/', strtolower(Str::ascii($text)), -1, PREG_SPLIT_NO_EMPTY);
    }
}
