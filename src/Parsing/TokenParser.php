<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Parsing;

final class TokenParser
{
    private static function findIndex(string $haystack, string $needle, int $offset = 0): int
    {
        $pos = strpos($haystack, $needle, $offset);
        return $pos === false ? -1 : $pos;
    }

    public static function findBoundary(int $pointer, string $line): int
    {
        $lineLength = strlen($line);
        $nextSpace = self::findIndex($line, ' ', $pointer + 1);
        $nextBrace = self::findIndex($line, '{', $pointer + 1);
        $nextSigil = $lineLength;

        $pointer++;

        while ($pointer < $lineLength) {
            if (in_array($line[$pointer], ['@', '#', '~'])) {
                $nextSigil = $pointer;
                break;
            }
            $pointer++;
        }

        if ($nextSpace > 0 && $nextSigil < $nextBrace) {
            return $nextSpace;
        } elseif ($nextBrace !== -1) {
            return $nextBrace;
        } elseif ($nextSpace !== -1) {
            return $nextSpace;
        }

        return $lineLength;
    }

    public static function parseBraces(int $nextBrace, string $line): ?array
    {
        $output = [
            'quantity' => null,
            'measure' => null,
        ];

        $open = $nextBrace;
        $close = self::findIndex($line, '}', $open + 1);

        if ($close === -1) { return null; }

        $value = explode('%', substr($line, $open + 1, $close - $open - 1));

        if (count($value) > 2) {
            // invalid brace data like {2%cups%small}
            return null;
        } elseif (count($value) === 1 && empty($value[0])) {
            // not an error
            // braces are empty, so it's just a delimiter
            // e.g. @olive oil{}
            return $output;
        } else {
            $parsedQuantity = null;

            if (str_contains($value[0], '/')) {
                $parts = explode('/', $value[0]);
                if (count($parts) === 2) {
                    $parsedQuantity = ((float)$parts[0] / (float)$parts[1]);
                }
            } else {
                $parsedQuantity = is_numeric($value[0]) ? (float)$value[0] : null;
            }

            $output['quantity'] = $parsedQuantity;

            // check if we have a measure, and save it
            if (!empty($value[1] ?? null)) {
                $output['measure'] = $value[1];
            }
        }

        return $output;
    }

    public static function parse(int $pointer, string $line): array
    {
        $name = '';
        $quantity = null;
        $measure = null;
        $note = null;
        $optional = false;

        // find "{" or " " to know where the ingredient name ends
        $boundary = self::findBoundary($pointer, $line);

        // also check again for "{" to see if the brace is the delimiter
        $nextBrace = self::findIndex($line, '{', $pointer + 1);

        // if the brace is indeed the delimiter, then we need to find the matching pair
        if ($boundary === $nextBrace) {
            $braceContents = self::parseBraces($nextBrace, $line);

            if ($braceContents !== null) {
                $quantity = $braceContents['quantity'];
                $measure = $braceContents['measure'];
            }

            // extract name from in between the sigil and the boundary
            $name = substr($line, $pointer + 1, $boundary - $pointer - 1);
            // set the boundary to the next position of the closing brace
            $boundary = self::findIndex($line, '}', $nextBrace + 1);
        } else {
            $name = substr($line, $pointer + 1, $boundary - $pointer - 1);
        }

        if (($name[0] ?? null) === '*') {
            $optional = true;
            $name = substr($name, 1);
        }

        $openingParenthesis = self::findIndex($line, '(', $boundary);
        $closingParenthesis = self::findIndex($line, ')', $openingParenthesis);

        if ($openingParenthesis === $boundary + 1 && $closingParenthesis > 0) {
            $note = substr($line, $openingParenthesis + 1, $closingParenthesis - $openingParenthesis - 1);
            $boundary = $closingParenthesis;
        }

        return [
            [
                'name' => $name,
                'quantity' => $quantity,
                'measure' => $measure,
                'note' => $note,
                'optional' => $optional,
            ],
            $boundary,
        ];
    }
}
