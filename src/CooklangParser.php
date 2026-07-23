<?php

declare(strict_types=1);

namespace Devapeu\Cooklang;

use Devapeu\Cooklang\Models\Ingredient;
use Devapeu\Cooklang\Models\Instruction;
use Devapeu\Cooklang\Models\Recipe;
use Devapeu\Cooklang\Parsing\Flusher;
use Devapeu\Cooklang\Parsing\Formatter;
use Devapeu\Cooklang\Parsing\TokenParser;
use Symfony\Component\Yaml\Yaml;

final class CooklangParser
{
    public static function parse(string $source, ?ParserOptions $options = null): Recipe
    {
        $options ??= new ParserOptions();

        $sections = [];
        $ingredients = [];
        $cookware = [];
        $instructions = [];

        $rawLines = explode("\n", $source);
        $lines = array_map('trim', $rawLines);

        $tempMeta = [];
        $tempSection = null;
        $tempInstruction = '';

        $lineCount = count($lines);

        for ($i = 0; $i < $lineCount; $i++) {
            $line = $lines[$i];
            $chunk = substr($line, 0, 3);

            if ($chunk === '-- ') {
                // this is a comment so we skip it
                continue;
            } elseif ($line === '---' && $line === $lines[0]) {
                // YAML frontmatter metadata block: collect the raw (untrimmed)
                // lines up to the closing fence so indentation-sensitive YAML
                // (nested maps, lists) parses correctly, then merge it into meta.
                $yamlLines = [];
                $i++;

                while ($i < $lineCount && $lines[$i] !== '---') {
                    $yamlLines[] = $rawLines[$i];
                    $i++;
                }

                $yaml = Yaml::parse(implode("\n", $yamlLines));

                if (is_array($yaml)) {
                    $tempMeta = [...$tempMeta, ...$yaml];
                }
            } elseif ($chunk === '>> ') {
                // this is a metadata key value pair
                $parts = substr($line, 3)
                        |> (fn($x) => explode(':', $x, 2))
                        |> (fn($x) => array_map('trim', $x));
                $key = $parts[0] ?? null;
                $value = $parts[1] ?? null;

                if (!$key || !$value) {
                    continue;
                }

                $tempMeta[$key] = $value;
            } elseif (($line[0] ?? '') === '=') {
                // this is a section

                // if there is a section and we hit another one, push it
                Flusher::flushSection($tempSection, $sections);

                // initialize section
                $tempSection = [
                    'name' => trim(str_replace('=', '', $line)),
                    'instructions' => [],
                    'ingredients' => [],
                    'cookware' => [],
                ];
            } elseif (trim($line) === '') {
                // this is an empty line, so we must push an instruction

                // if we are working with a temp section, push it there instead
                Flusher::flushInstruction($tempInstruction, $tempSection, $instructions);
                $tempInstruction = '';
            } else {
                // we must check what ingredients, cookware or timers are in this line
                // push them to the recipe and also format them nicely

                $pointer = 0;
                $formattedInstruction = '';
                $lineLength = strlen($line);

                // read every character in this line
                while ($pointer < $lineLength) {
                    // set easy name for this character
                    $ch = $line[$pointer];

                    // inline comment, quit parsing this line
                    if ($ch === '-' && ($line[$pointer + 1] ?? '') === '-') {
                        break;
                    }

                    if (in_array($ch, ['@', '#', '~'], true)) {
                        // find the name, quantity, measure, notes;
                        // also the boundary to know what position to skip to
                        [$data, $boundary] = TokenParser::parse($pointer, $line);

                        // check for sigils
                        if ($ch === '@') {
                            // format readable ingredient string
                            $formattedInstruction .= Formatter::formatIngredient(
                                $data,
                                $options->ingredientTag,
                            );

                            // Configure ingredient array to pass to either section, if applicable, or recipe root
                            if ($tempSection !== null) {
                                $tempSection['ingredients'][] = $data;
                            } else {
                                $ingredients[] = $data;
                            }
                        } elseif ($ch === '#') {
                            $formattedInstruction .= Formatter::formatCookware(
                                $data['name'],
                                $options->cookwareTag,
                            );

                            if ($tempSection !== null) {
                                $tempSection['cookware'][] = $data['name'];
                            } else {
                                $cookware[] = $data['name'];
                            }
                        } elseif ($ch === '~') {
                            $formattedInstruction .= Formatter::formatTimer(
                                $data,
                                $options->timerTag,
                            );
                        }

                        // the boundary lands on a delimiter: a space is real content and
                        // must be reprocessed by the loop, while a closing "}" or ")" is
                        // syntax that should be consumed
                        $isSpaceBoundary = $boundary >= 0
                            && $boundary < $lineLength
                            && $line[$boundary] === ' ';
                        $pointer = $isSpaceBoundary ? $boundary : $boundary + 1;
                    } else {
                        // add characters to the instruction
                        $formattedInstruction .= $ch;
                        // move pointer forward
                        $pointer++;
                    }
                }

                // add formatted instruction to temp instruction value
                // if the instruction has some text already, add space inbetween to prevent joint words
                $tempInstruction .= (strlen($tempInstruction) > 0 ? ' ' : '') . $formattedInstruction;
            }
        }

        // flush last instruction we had in memory
        Flusher::flushInstruction($tempInstruction, $tempSection, $instructions);

        // flush last section left in memory
        Flusher::flushSection($tempSection, $sections);

        return new Recipe(
            meta: $tempMeta,
            ingredients: array_map(
                static fn (array $ingredient): Ingredient => new Ingredient(...$ingredient),
                $ingredients,
            ),
            instructions: array_map(
                static fn (string $instruction): Instruction => new Instruction($instruction),
                $instructions,
            ),
            cookware: $cookware,
            sections: $sections,
        );
    }
}
