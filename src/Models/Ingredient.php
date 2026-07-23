<?php

declare(strict_types=1);

namespace Devapeu\Cooklang\Models;

use JsonSerializable;

final readonly class Ingredient implements JsonSerializable
{
    public function __construct(
        public string $name,
        public string|float|null $quantity = null,
        public ?string $measure = null,
        public ?string $note = null,
        public bool $optional = false,
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'measure' => $this->measure,
            'note' => $this->note,
            'optional' => $this->optional,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}