<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Step::class, function (Faker $faker) {
    return [
        'index' => $faker->numberBetween($min=1, $max=10),
        'name' => $faker->name,
    ];
});
