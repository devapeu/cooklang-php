<?php

use Devapeu\Cooklang\Parsing\TokenParser;

test('reads line until end of string', function () {
    $line = '@salt';
    expect(TokenParser::findBoundary(1, $line))->toBe(5);
});

test('reads line until {', function () {
    $line = '@milk{5%cups}';
    expect(TokenParser::findBoundary(1, $line))->toBe(5);
});

test('reads line until space', function () {
    $line = '@salt into the mix.';
    expect(TokenParser::findBoundary(1, $line))->toBe(5);
});

test('reads line until next { when both a space and {} are present', function () {
    $line = '@green onions{1%bunch}';
    expect(TokenParser::findBoundary(1, $line))->toBe(13);
});

test('reads first match only when delimited by space', function () {
    $line = '@salt with @onions{3}';
    expect(TokenParser::findBoundary(1, $line))->toBe(5);
});

test('reads first match only with quantity', function () {
    $line = '@onions{3} and @garlic{2%cloves}';
    expect(TokenParser::findBoundary(1, $line))->toBe(7);
});

test('reads first match only with quantity, when it has spaces', function () {
    $line = '@green onions{3} and @garlic{2%cloves}';
    expect(TokenParser::findBoundary(1, $line))->toBe(13);
});