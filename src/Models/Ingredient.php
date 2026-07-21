<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

final readonly class Ingredient
{
    public function __construct(
        public string $name,
        public string|float|null $quantity = null,
        public ?string $measure = null,
        public ?string $note = null,
        public bool $optional = false,
    ) {}
}