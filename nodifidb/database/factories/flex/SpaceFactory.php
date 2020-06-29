<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Space::class, function (Faker $faker) {
    return [
        'name' => $faker->name
    ];
});
