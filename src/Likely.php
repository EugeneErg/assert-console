<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

/**
 * What a person has meant by a name with a slip in it.
 *
 * @internal
 */
final class Likely
{
    /** @param array<array-key, string> $known */
    public static function of(string $name, array $known): string
    {
        $distances = [];

        foreach ($known as $candidate) {
            $distance = levenshtein($name, $candidate);

            if ($distance <= intdiv(\strlen($candidate), 3)) {
                $distances[$candidate] = $distance;
            }
        }

        asort($distances);
        $likely = array_key_first($distances);

        return $likely === null ? '' : " Did you mean {$likely}?";
    }
}
