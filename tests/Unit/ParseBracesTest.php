<?php

use Devapeu\Cooklang\Parsing\TokenParser;

test('returns quantity and measure when both are defined', function () {
    $line = '@evaporated milk{2%cups}';
    $nextBrace = 16;

    $result = TokenParser::parseBraces($nextBrace, $line);

    expect($result['quantity'])->toBe(2.0)
        ->and($result['measure'])->toBe('cups');
});

test('returns null when brace pair is incomplete', function () {
    $line = '@eggs { and I forgot to close it!';
    $nextBrace = 6;

    expect(TokenParser::parseBraces($nextBrace, $line))->toBeNull();
});

test('returns quantity only when no measure has been defined', function () {
    $line = '@eggs{2}';
    $nextBrace = 5;

    $result = TokenParser::parseBraces($nextBrace, $line);

    expect($result['quantity'])->toBe(2.0)
        ->and($result['measure'])->toBeNull();
});

test('returns null for quantity and measure when braces are empty', function () {
    $line = '@olive oil{}';
    $nextBrace = 10;

    $result = TokenParser::parseBraces($nextBrace, $line);

    expect($result['quantity'])->toBeNull()
        ->and($result['measure'])->toBeNull();
});

test('returns decimal number and measure for fraction quantity', function () {
    $line = '@water{1/2%liters}';
    $nextBrace = 6;

    $result = TokenParser::parseBraces($nextBrace, $line);

    expect($result['quantity'])->toBe(0.5)
        ->and($result['measure'])->toBe('liters');
});

test('returns decimal number and measure for decimal quantity', function () {
    $line = '@water{0.5%liters}';
    $nextBrace = 6;

    $result = TokenParser::parseBraces($nextBrace, $line);

    expect($result['quantity'])->toBe(0.5)
        ->and($result['measure'])->toBe('liters');
});
