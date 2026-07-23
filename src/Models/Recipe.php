<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

use JsonSerializable;

final readonly class Recipe implements JsonSerializable
{
    /**
     * @param Ingredient[] $ingredients
     * @param Instruction[] $instructions
     * @param string[] $cookware
     * @param Section[] $sections
     */
    public function __construct(
        public array $meta,
        public array $ingredients,
        public array $instructions,
        public array $cookware,
        public array $sections,
    ) {}

    /**
     * @return string[] instructions with ingredient tags stripped
     */
    public function plainInstructions(): array
    {
        return array_map(static fn (Instruction $instruction): string => $instruction->plain(), $this->instructions);
    }

    public function toArray(): array
    {
        return [
            'meta' => $this->meta,
            'ingredients' => array_map(static fn (Ingredient $ingredient): array => $ingredient->toArray(), $this->ingredients),
            'instructions' => array_map(static fn (Instruction $instruction): array => $instruction->toArray(), $this->instructions),
            'cookware' => $this->cookware,
            'sections' => array_map(static fn (Section $section): array => $section->toArray(), $this->sections),
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
