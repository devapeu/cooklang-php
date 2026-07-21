<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

final readonly class Recipe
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
}
