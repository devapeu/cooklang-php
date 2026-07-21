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
}
