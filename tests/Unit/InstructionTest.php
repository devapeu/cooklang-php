<?php

use Devapeu\Cooklang\Models\Instruction;

test('casts to its tagged text', function () {
    $instruction = new Instruction('Add <ingredient>2 cups of flour</ingredient> to the mix.');

    expect((string) $instruction)->toBe('Add <ingredient>2 cups of flour</ingredient> to the mix.');
});

test('plain() strips tags', function () {
    $instruction = new Instruction('Add <ingredient>2 cups of flour</ingredient> to the mix.');

    expect($instruction->plain())->toBe('Add 2 cups of flour to the mix.');
});

test('plain() is a no-op when there are no tags', function () {
    $instruction = new Instruction('Knead for 10 minutes.');

    expect($instruction->plain())->toBe('Knead for 10 minutes.');
});
