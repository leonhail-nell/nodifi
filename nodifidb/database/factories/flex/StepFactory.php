<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Step;
use Faker\Generator as Faker;

$factory->define(Step::class, function (Faker $faker) {
    return [
        'index' => $faker->numberBetween(1, 10),
        'name' => $faker->name(),
    ];
});
