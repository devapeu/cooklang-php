<?php

declare(strict_types=1);

namespace Devapeu\Cooklang;

final class ParserOptions
{
    public function __construct(
        public ?string $ingredientTag = 'ingredient',
        public ?string $cookwareTag = 'cookware',
        public ?string $timerTag = 'timer',
    ) {}
}
