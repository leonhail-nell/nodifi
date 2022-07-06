<?php

use App\Models\Flex\Block;
use Faker\Generator as Faker;

$factory->define(Block::class, function (Faker $faker) {
    return [
        'order' => $faker->numberBetween(1, 10),
    ];
});
