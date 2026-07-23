<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

use JsonSerializable;

final readonly class Section implements JsonSerializable
{
    /**
     * @param Ingredient[] $ingredients
     * @param Instruction[] $instructions
     * @param string[] $cookware
     */
    public function __construct(
        public string $name,
        public array  $ingredients,
        public array  $instructions,
        public array  $cookware,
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
            'name' => $this->name,
            'ingredients' => array_map(static fn (Ingredient $ingredient): array => $ingredient->toArray(), $this->ingredients),
            'instructions' => array_map(static fn (Instruction $instruction): array => $instruction->toArray(), $this->instructions),
            'cookware' => $this->cookware,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
