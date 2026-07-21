<?php

use Devapeu\Cooklang\Parsing\TokenParser;

test('parses a bare ingredient name with no quantity, measure, or note', function () {
    $line = '@salt';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'salt',
        'quantity' => null,
        'measure' => null,
        'note' => null,
        'optional' => false,
    ])->and($boundary)->toBe(5);
});

test('parses an ingredient name followed by other words on the line', function () {
    $line = '@salt into the mix.';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result['name'])->toBe('salt')
        ->and($boundary)->toBe(5);
});

test('parses quantity and measure from braces', function () {
    $line = '@milk{5%cups}';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'milk',
        'quantity' => 5.0,
        'measure' => 'cups',
        'note' => null,
        'optional' => false,
    ])->and($boundary)->toBe(12);
});

test('parses a multi-word ingredient name before braces', function () {
    $line = '@evaporated milk{2%cups} in a bowl';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result['name'])->toBe('evaporated milk')
        ->and($result['quantity'])->toBe(2.0)
        ->and($result['measure'])->toBe('cups')
        ->and($boundary)->toBe(23);
});

test('parses a fraction quantity', function () {
    $line = '@water{1/2%liters}';

    [$result] = TokenParser::parse(0, $line);

    expect($result['quantity'])->toBe(0.5);
    expect($result['measure'])->toBe('liters');
});

test('marks an ingredient optional when prefixed with *', function () {
    $line = '@*eggs{2}';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'eggs',
        'quantity' => 2.0,
        'measure' => null,
        'note' => null,
        'optional' => true,
    ])->and($boundary)->toBe(8);
});

test('parses quantity, measure, and note together for an optional ingredient', function () {
    $line = '@*eggs{2%large}(room temperature)';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'eggs',
        'quantity' => 2.0,
        'measure' => 'large',
        'note' => 'room temperature',
        'optional' => true,
    ])->and($boundary)->toBe(32);
});

test('parses a note that follows empty braces', function () {
    $line = '@olive oil{}(fresh)';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'olive oil',
        'quantity' => null,
        'measure' => null,
        'note' => 'fresh',
        'optional' => false,
    ])->and($boundary)->toBe(18);
});

test('parses quantity, measure, and note together', function () {
    $line = '@garlic{2%cloves}(minced)';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'garlic',
        'quantity' => 2.0,
        'measure' => 'cloves',
        'note' => 'minced',
        'optional' => false,
    ])->and($boundary)->toBe(24);
});

test('parses only the first ingredient when the line has multiple', function () {
    $line = '@onions{3} and @garlic{2%cloves}';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result['name'])->toBe('onions')
        ->and($result['quantity'])->toBe(3.0)
        ->and($boundary)->toBe(9);
});

test('parses starting from a pointer positioned at a later token', function () {
    $line = '@onions{3} and @garlic{2%cloves}';

    [$result, $boundary] = TokenParser::parse(15, $line);

    expect($result)->toBe([
        'name' => 'garlic',
        'quantity' => 2.0,
        'measure' => 'cloves',
        'note' => null,
        'optional' => false,
    ])->and($boundary)->toBe(31);
});

test('parses a cookware token using the # sigil', function () {
    $line = '#oven';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result['name'])->toBe('oven')
        ->and($boundary)->toBe(5);
});

test('parses a timer token using the ~ sigil', function () {
    $line = '~timer{10%minutes}';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result)->toBe([
        'name' => 'timer',
        'quantity' => 10.0,
        'measure' => 'minutes',
        'note' => null,
        'optional' => false,
    ])->and($boundary)->toBe(17);
});

test('falls back to null quantity and measure when the brace is unclosed', function () {
    $line = '@eggs{';

    [$result, $boundary] = TokenParser::parse(0, $line);

    expect($result['name'])->toBe('eggs')
        ->and($result['quantity'])->toBeNull()
        ->and($result['measure'])->toBeNull()
        ->and($boundary)->toBe(-1);
});
