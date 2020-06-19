<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Flow::class, function (Faker $faker) {
    return [
        'slug' => implode('-', $faker->words($nb = 3, $asText = false)),
        'description' => $faker->text($maxNbChars = 200),
        'controller' => $faker->word,
    ];
});
