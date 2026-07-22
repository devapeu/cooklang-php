<?php

use Devapeu\Cooklang\Parsing\Formatter;

test('formatIngredient renders quantity and measure', function () {
    $ingredient = ['name' => 'flour', 'quantity' => 2.0, 'measure' => 'cups'];

    expect(Formatter::formatIngredient($ingredient))->toBe('2 cups of flour');
});

test('formatIngredient renders quantity without measure', function () {
    $ingredient = ['name' => 'eggs', 'quantity' => 2.0, 'measure' => null];

    expect(Formatter::formatIngredient($ingredient))->toBe('2 eggs');
});

test('formatIngredient renders bare name with no quantity or measure', function () {
    $ingredient = ['name' => 'salt', 'quantity' => null, 'measure' => null];

    expect(Formatter::formatIngredient($ingredient))->toBe('salt');
});

test('formatIngredient wraps the output in a tag when one is given', function () {
    $ingredient = ['name' => 'flour', 'quantity' => 2.0, 'measure' => 'cups'];

    expect(Formatter::formatIngredient($ingredient, 'ingredient'))
        ->toBe('<ingredient>2 cups of flour</ingredient>');
});

test('formatCookware renders the bare name', function () {
    expect(Formatter::formatCookware('bowl'))->toBe('bowl');
});

test('formatCookware wraps the name in a tag when one is given', function () {
    expect(Formatter::formatCookware('bowl', 'cookware'))->toBe('<cookware>bowl</cookware>');
});

test('formatTimer renders quantity and measure', function () {
    $timer = ['quantity' => 15.0, 'measure' => 'minutes'];

    expect(Formatter::formatTimer($timer))->toBe('15 minutes');
});

test('formatTimer wraps the output in a tag when one is given', function () {
    $timer = ['quantity' => 15.0, 'measure' => 'minutes'];

    expect(Formatter::formatTimer($timer, 'timer'))->toBe('<timer>15 minutes</timer>');
});

test('formatTimer renders nothing when there is no measure', function () {
    $timer = ['quantity' => 15.0, 'measure' => null];

    expect(Formatter::formatTimer($timer))->toBe('');
    expect(Formatter::formatTimer($timer, 'timer'))->toBe('');
});
