<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Block::class, function (Faker $faker) {
    return [
        'order' => $faker->numberBetween($min=1, $max=10)
    ];
});
