<?php

use Devapeu\Cooklang\ParserOptions;
use Devapeu\Cooklang\CooklangParser;

test('saves a split line as a single instruction sentence', function () {
    $recipe = <<<Cooklang

        Crack fresh eggs on a
        cast iron skillet with hot oil
        for a minute or two.

        Cooklang;

    expect(CooklangParser::parse($recipe)->instructions[0]->text())
        ->toBe('Crack fresh eggs on a cast iron skillet with hot oil for a minute or two.');
});

test('splits lines without leading space', function () {
    $recipe = <<<Cooklang

        Add eggs to a frying pan on low heat.

        Cooklang;

    expect(CooklangParser::parse($recipe)->instructions[0]->text())
        ->toBe('Add eggs to a frying pan on low heat.');
});

test('handles multiple instruction lines', function () {
    $recipe = <<<Cooklang

        Add eggs to a frying pan on low heat.

        Cook for a minute or two.

        Serve with toast.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->instructions)->toHaveCount(3)
        ->and($result->instructions[0]->text())->toBe('Add eggs to a frying pan on low heat.')
        ->and($result->instructions[1]->text())->toBe('Cook for a minute or two.')
        ->and($result->instructions[2]->text())->toBe('Serve with toast.');
});

test('writes sections to object', function () {
    // Section titles only need = at the beginning, per the Cooklang spec.
    // == at the end of the section name is purely visual and should be ignored.
    $recipe = <<<Cooklang
        == Dough ==
        Mix flour, eggs and salt into a bowl.
        Knead for 10 minutes.
        Let it rest.

        = Filling
        Cook onions and garlic in a frying pan.
        Add ground beef.
        Season with salt, cumin and oregano.

        Cooklang;

    $sections = CooklangParser::parse($recipe)->sections;

    expect($sections)->toBeArray();
    expect($sections)->toHaveCount(2);
    expect($sections[0]->name)->toBe('Dough');
    expect($sections[1]->name)->toBe('Filling');
});

test('parses ingredients data in sections', function () {
    $recipe = <<<Cooklang

        == Filling

        Mix and knead @flour{2%cups}, @eggs{2} and @butter in a bowl.

        Cooklang;

    $ingredients = CooklangParser::parse($recipe)->sections[0]->ingredients;

    expect($ingredients[0]->name)->toBe('flour')
        ->and($ingredients[0]->quantity)->toBe(2.0)
        ->and($ingredients[0]->measure)->toBe('cups')
        ->and($ingredients[1]->name)->toBe('eggs')
        ->and($ingredients[1]->quantity)->toBe(2.0)
        ->and($ingredients[1]->measure)->toBeNull()
        ->and($ingredients[2]->name)->toBe('butter')
        ->and($ingredients[2]->quantity)->toBeNull()
        ->and($ingredients[2]->measure)->toBeNull();

});

test('includes ingredients in sections', function () {
    $recipe = <<<Cooklang

        == Dough
        Mix and knead @flour{4%cups} and @butter{90%grams} in a bowl.
        Let it rest in the fridge for 1 hour.

        == Filling
        Fry @ground beef{500%grams} in hot @oil.
        Chop and add @onions{2}, cook until translucent.
        Cooklang;

    $sections = CooklangParser::parse($recipe)->sections;

    expect($sections[0]->ingredients)->toHaveCount(2)
        ->and($sections[1]->ingredients)->toHaveCount(3)
        ->and($sections[0]->instructions[0]->plain())->toBe('Mix and knead 4 cups of flour and 90 grams of butter in a bowl. Let it rest in the fridge for 1 hour.')
        ->and($sections[0]->instructions[0]->text())->toBe('Mix and knead <ingredient>4 cups of flour</ingredient> and <ingredient>90 grams of butter</ingredient> in a bowl. Let it rest in the fridge for 1 hour.');
});

test('includes ingredients', function () {
    $recipe = 'Pour @oil in a frying pan, then add @eggs{2}.';

    expect(CooklangParser::parse($recipe)->ingredients)->toHaveCount(2);
});

test('includes notes', function () {
    $recipe = 'Add @green onions{2%stalks}(chopped and diced)';

    expect(CooklangParser::parse($recipe)->ingredients[0]->note)->toBe('chopped and diced');
});

test('does not skip ahead when () are present', function () {
    $recipe = 'Add @salt{1%tsp} to the boiling water (just a little bit).';

    $result = CooklangParser::parse($recipe);

    expect($result->ingredients[0]->note)->toBeNull()
        ->and($result->instructions[0]->text())
        ->toBe('Add <ingredient>1 tsp of salt</ingredient> to the boiling water (just a little bit).');
});

test('wraps ingredients in an <ingredient> tag by default', function () {
    $recipe = 'Add @flour{2%cups} to the mix.';

    $result = CooklangParser::parse($recipe);

    expect($result->instructions[0]->text())
        ->toBe('Add <ingredient>2 cups of flour</ingredient> to the mix.');
});

test('supports overriding the ingredient tag', function () {
    $recipe = 'Add @flour{2%cups} to the mix.';

    $result = CooklangParser::parse($recipe, new ParserOptions(ingredientTag: 'span'));

    expect($result->ingredients[0]->name)->toBe('flour')
        ->and($result->instructions[0]->text())
        ->toBe('Add <span>2 cups of flour</span> to the mix.');
});

test('supports disabling the ingredient tag', function () {
    $recipe = 'Add @flour{2%cups} to the mix.';

    $result = CooklangParser::parse($recipe, new ParserOptions(ingredientTag: null));

    expect($result->instructions[0]->text())->toBe('Add 2 cups of flour to the mix.');
});

test('wraps cookware and timers in tags by default', function () {
    $recipe = 'Pour into a #bowl and leave to stand for ~{15%minutes}.';

    $result = CooklangParser::parse($recipe);

    expect($result->instructions[0]->text())
        ->toBe('Pour into a <cookware>bowl</cookware> and leave to stand for <timer>15 minutes</timer>.');
});

test('supports overriding the cookware and timer tags', function () {
    $recipe = 'Pour into a #bowl and leave to stand for ~{15%minutes}.';

    $result = CooklangParser::parse($recipe, new ParserOptions(cookwareTag: 'span', timerTag: 'em'));

    expect($result->instructions[0]->text())
        ->toBe('Pour into a <span>bowl</span> and leave to stand for <em>15 minutes</em>.');
});

test('supports disabling the cookware and timer tags', function () {
    $recipe = 'Pour into a #bowl and leave to stand for ~{15%minutes}.';

    $result = CooklangParser::parse($recipe, new ParserOptions(cookwareTag: null, timerTag: null));

    expect($result->instructions[0]->text())
        ->toBe('Pour into a bowl and leave to stand for 15 minutes.');
});

test('plainInstructions() strips ingredient tags without needing parser options', function () {
    $recipe = 'Add @flour{2%cups} to the mix.';

    $result = CooklangParser::parse($recipe);

    expect($result->instructions[0]->text())
        ->toBe('Add <ingredient>2 cups of flour</ingredient> to the mix.')
        ->and($result->plainInstructions()[0])
        ->toBe('Add 2 cups of flour to the mix.');
});

test('marks ingredients as optional', function () {
    $recipe = 'Add @*black olives{} to garnish.';

    $result = CooklangParser::parse($recipe);

    expect($result->ingredients[0]->name)->toBe('black olives')
        ->and($result->ingredients[0]->optional)->toBeTrue();
});

test('skips lines that start with --', function () {
    $recipe = <<<Cooklang
        -- Should try scrambled egg another time.
        Add eggs to a frying pan on low heat.
        Cooklang;

    expect(CooklangParser::parse($recipe)->instructions[0]->text())
        ->toBe('Add eggs to a frying pan on low heat.');
});

test('skips rest of line with comment', function () {
    $recipe = 'Add eggs to a frying pan on low heat. -- Or was it high heat?';

    expect(CooklangParser::parse($recipe)->instructions[0]->text())
        ->toBe('Add eggs to a frying pan on low heat. ');
});

test('parses metadata', function () {
    $recipe = <<<Cooklang

        >> servings: 2
        >> name: Fried Egg

        Add @eggs{2} to a #frying pan{}.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->meta['servings'])->toBe('2')
        ->and($result->meta['name'])->toBe('Fried Egg');
});

test('parses a YAML frontmatter metadata block', function () {
    $recipe = <<<Cooklang
        ---
        servings: 2
        name: Fried Egg
        ---

        Add @eggs{2} to a #frying pan{}.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->meta['servings'])->toBe(2)
        ->and($result->meta['name'])->toBe('Fried Egg');
});

test('parses nested values inside a YAML frontmatter block', function () {
    $recipe = <<<Cooklang
        ---
        tags: [breakfast, quick]
        source:
          name: Jamie Oliver
          url: https://example.com
        ---

        Add @eggs{2} to a #frying pan{}.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->meta['tags'])->toBe(['breakfast', 'quick'])
        ->and($result->meta['source'])->toBe([
            'name' => 'Jamie Oliver',
            'url' => 'https://example.com',
        ]);
});

test('YAML frontmatter and >> metadata lines can be combined, later lines winning', function () {
    $recipe = <<<Cooklang
        ---
        servings: 2
        name: Fried Egg
        ---

        >> servings: 4

        Add @eggs{2} to a #frying pan{}.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->meta['servings'])->toBe('4')
        ->and($result->meta['name'])->toBe('Fried Egg');
});

test('skips bad lines', function () {
    $recipe = <<<Cooklang

        >> servings:
        >> : 90 minutes
        >> description: it's a nice recipe, sir.

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->meta['servings'] ?? null)->toBeNull()
        ->and($result->meta['description'])->toBe("it's a nice recipe, sir.")
        ->and($result->meta)->toHaveCount(1);
});

test('parses the standard example', function () {
    $recipe = <<<Cooklang

        Crack the @eggs{3}(any type) into a blender, then add the @flour{125%g},
        @milk{250%ml} and @sea salt{1%pinch}, and blitz until smooth.

        Pour into a #bowl and leave to stand for ~{15%minutes}.

        Melt the @butter in a #large non-stick frying pan{} on
        a medium heat, then tilt the pan so the butter coats the surface.

        Pour in 1 ladle of batter and tilt again, so that the batter
        spreads all over the base, then cook for 1 to 2 minutes,
        or until it starts to come away from the sides.

        Once golden underneath, flip the pancake over and cook for 1 further
        minute, or until cooked through.

        Serve straightaway with your favourite topping. -- Add your favorite
        -- topping here to make sure it's included in your meal plan!

        Cooklang;

    $result = CooklangParser::parse($recipe);

    expect($result->ingredients[0]->name)->toBe('eggs')
        ->and($result->ingredients[0]->quantity)->toBe(3.0)
        ->and($result->ingredients[0]->measure)->toBeNull()
        ->and($result->ingredients[0]->note)->toBe('any type')
        ->and($result->ingredients[1]->name)->toBe('flour')
        ->and($result->ingredients[1]->quantity)->toBe(125.0)
        ->and($result->ingredients[1]->measure)->toBe('g')
        ->and($result->instructions[0]->text())->toBe(
            'Crack the <ingredient>3 eggs</ingredient> into a blender, then add the <ingredient>125 g of flour</ingredient>, '
            . '<ingredient>250 ml of milk</ingredient> and <ingredient>1 pinch of sea salt</ingredient>, and blitz until smooth.'
        )->and($result->instructions[0]->plain())->toBe(
            'Crack the 3 eggs into a blender, then add the 125 g of flour, '
            . '250 ml of milk and 1 pinch of sea salt, and blitz until smooth.'
        )
        ->and($result->cookware[0])->toBe('bowl')
        ->and($result->cookware[1])->toBe('large non-stick frying pan')
        ->and($result->instructions[1]->text())
        // regression: a cookware or timer token without braces must not swallow
        // the space that follows it
        ->toBe('Pour into a <cookware>bowl</cookware> and leave to stand for <timer>15 minutes</timer>.');
});
