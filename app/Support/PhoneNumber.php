<?php

namespace App\Support;

/**
 * Phone numbers are stored in one format (+905331234567), so the same number typed
 * as "0533 123 4567" or "+90 (533) 123 45 67" is recognised as a duplicate.
 */
class PhoneNumber
{
    /** 10 digits after +90, or an ordinary international number. */
    public const PATTERN = '/^(\+90[2-5]\d{9}|\+(?!90)[1-9]\d{7,14})$/';

    /** Returns the stored format, or the input unchanged when it cannot be a phone number. */
    public static function normalize(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }

        if (! preg_match('/^\+?[0-9 ().\-]+$/', $input)) {
            return $input;
        }

        $digits = preg_replace('/\D/', '', $input);

        if (str_starts_with($input, '+')) {
            $number = $digits;
        } elseif (str_starts_with($digits, '00')) {
            $number = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $number = '90'.substr($digits, 1);
        } elseif (strlen($digits) === 10) {
            $number = '90'.$digits;
        } else {
            $number = $digits;
        }

        // "+90 0533 ..." is a common mistake: drop the extra zero.
        $number = preg_replace('/^900/', '90', $number);

        return '+'.$number;
    }

    /** Spaced version for the screen: +90 533 123 45 67. */
    public static function format(?string $phone): string
    {
        return preg_replace('/^\+90(\d{3})(\d{3})(\d{2})(\d{2})$/', '+90 $1 $2 $3 $4', (string) $phone);
    }
}
