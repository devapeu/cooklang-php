<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

final readonly class Section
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
}
