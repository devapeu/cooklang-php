<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

final readonly class Instruction implements \Stringable
{
    public function __construct(
        private string $text,
    ) {}

    public function text(): string
    {
        return $this->text;
    }

    public function plain(): string
    {
        return strip_tags($this->text);
    }

    public function __toString(): string
    {
        return $this->text;
    }
}
