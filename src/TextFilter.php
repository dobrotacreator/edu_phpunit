<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class TextFilter
{
    public function filterBadWords(string $text, array $badWordsList): string
    {
        if ($badWordsList === []) {
            return $text;
        }

        $normalized = array_filter(array_map(function ($word) {
            if (!is_string($word) || $word === '') {
                return null;
            }

            return preg_quote($word, '/');
        }, $badWordsList));

        if ($normalized === []) {
            throw new InvalidArgumentException('Bad words list must contain at least one non-empty string.');
        }

        $pattern = '/\b(' . implode('|', $normalized) . ')\b/iu';

        return (string) preg_replace_callback($pattern, function (array $matches): string {
            $length = mb_strlen($matches[1], 'UTF-8');

            return str_repeat('*', $length);
        }, $text);
    }

    public function censorEmail(string $text): string
    {
        $pattern = '/([A-Z0-9._%+-]+)@([A-Z0-9.-]+\\.[A-Z]{2,})/i';

        return (string) preg_replace_callback($pattern, function (array $matches): string {
            $local = $matches[1];
            $domain = $matches[2];
            $length = strlen($local);

            if ($length <= 2) {
                return str_repeat('*', $length) . '@' . $domain;
            }

            $first = $local[0];
            $last = $local[$length - 1];
            $middleLength = $length - 2;

            return $first . str_repeat('*', $middleLength) . $last . '@' . $domain;
        }, $text);
    }
}
