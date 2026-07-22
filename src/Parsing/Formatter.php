<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Parsing;

final class Formatter
{
    public static function formatIngredient(array $ingredient, ?string $tag = null): string
    {
        if ($ingredient['measure'] !== null) {
            $output = "{$ingredient['quantity']} {$ingredient['measure']} of {$ingredient['name']}";
        } elseif ($ingredient['quantity'] !== null) {
            $output = "{$ingredient['quantity']} {$ingredient['name']}";
        } else {
            $output = $ingredient['name'];
        }

        return $tag !== null ? "<{$tag}>{$output}</{$tag}>" : $output;
    }

    public static function formatCookware(string $name, ?string $tag = null): string
    {
        return $tag !== null ? "<{$tag}>{$name}</{$tag}>" : $name;
    }

    public static function formatTimer(array $timer, ?string $tag = null): string
    {
        if (($timer['measure'] ?? null) === null) {
            return '';
        }

        $output = "{$timer['quantity']} {$timer['measure']}";

        return $tag !== null ? "<{$tag}>{$output}</{$tag}>" : $output;
    }
}
