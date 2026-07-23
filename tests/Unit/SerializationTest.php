<?php

use Devapeu\Cooklang\CooklangParser;
use Devapeu\Cooklang\Models\Ingredient;
use Devapeu\Cooklang\Models\Instruction;
use Devapeu\Cooklang\Models\Section;

test('Ingredient::toArray() returns its properties', function () {
    $ingredient = new Ingredient(name: 'flour', quantity: 125.0, measure: 'g', note: 'sifted', optional: true);

    expect($ingredient->toArray())->toBe([
        'name' => 'flour',
        'quantity' => 125.0,
        'measure' => 'g',
        'note' => 'sifted',
        'optional' => true,
    ]);
});

test('Ingredient is JSON encodable', function () {
    // toEqual (loose ==), not toBe: JSON has no int/float distinction, so a
    // whole-number float like 2.0 round-trips through json_decode() as an int.
    $ingredient = new Ingredient(name: 'flour', quantity: 2.0, measure: 'g');

    expect(json_decode(json_encode($ingredient), true))->toEqual($ingredient->toArray());
});

test('Instruction::toArray() returns tagged and plain text', function () {
    $instruction = new Instruction('Add <ingredient>2 cups of flour</ingredient> to the mix.');

    expect($instruction->toArray())->toBe([
        'text' => 'Add <ingredient>2 cups of flour</ingredient> to the mix.',
        'plain' => 'Add 2 cups of flour to the mix.',
    ]);
});

test('Section::toArray() recursively serializes ingredients and instructions', function () {
    $section = new Section(
        name: 'Batter',
        ingredients: [new Ingredient(name: 'flour', quantity: 125.0, measure: 'g')],
        instructions: [new Instruction('Mix the <ingredient>flour</ingredient>.')],
        cookware: ['bowl'],
    );

    expect($section->toArray())->toBe([
        'name' => 'Batter',
        'ingredients' => [
            ['name' => 'flour', 'quantity' => 125.0, 'measure' => 'g', 'note' => null, 'optional' => false],
        ],
        'instructions' => [
            ['text' => 'Mix the <ingredient>flour</ingredient>.', 'plain' => 'Mix the flour.'],
        ],
        'cookware' => ['bowl'],
    ]);
});

test('Recipe::toArray() recursively serializes the whole parsed recipe', function () {
    $recipe = CooklangParser::parse(<<<Cooklang
        >> servings: 4

        Crack the @eggs{3} into a #bowl and whisk.

        = Serving =

        Serve with @toast{2%slices}.
        Cooklang);

    $array = $recipe->toArray();

    expect($array['meta'])->toBe(['servings' => '4'])
        ->and($array['ingredients'][0]['name'])->toBe('eggs')
        ->and($array['ingredients'][0]['quantity'])->toBe(3.0)
        ->and($array['cookware'])->toBe(['bowl'])
        ->and($array['sections'][0]['name'])->toBe('Serving')
        ->and($array['sections'][0]['ingredients'][0]['name'])->toBe('toast');
});

test('Recipe is JSON encodable end-to-end', function () {
    $recipe = CooklangParser::parse('Crack the @eggs{3} into a #bowl and whisk.');

    expect(json_decode(json_encode($recipe), true))->toEqual($recipe->toArray());
});
