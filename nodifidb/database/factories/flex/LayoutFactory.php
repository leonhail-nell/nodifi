<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Layout::class, function (Faker $faker) {
    return [
        'name' => $faker->name
    ];
});
