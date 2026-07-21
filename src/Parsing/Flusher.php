<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Parsing;

use Devapeu\Cooklang\Models\Ingredient;
use Devapeu\Cooklang\Models\Instruction;
use Devapeu\Cooklang\Models\Section;

final class Flusher
{
    public static function flushSection(?array $temp, array &$sections): void
    {
        if ($temp === null) {
            return;
        }

        $sections[] = new Section(
            name: $temp['name'],
            ingredients: array_map(
                static fn (array $ingredient): Ingredient => new Ingredient(...$ingredient),
                $temp['ingredients'],
            ),
            instructions: array_map(
                static fn (string $instruction): Instruction => new Instruction($instruction),
                $temp['instructions'],
            ),
            cookware: $temp['cookware'],
        );
    }

    public static function flushInstruction(string $tempInstruction, ?array &$tempSection, array &$instructions): void
    {
        if (!$tempInstruction) {
            return;
        }

        if ($tempSection !== null) {
            $tempSection['instructions'][] = $tempInstruction;
        } else {
            $instructions[] = $tempInstruction;
        }
    }
}
