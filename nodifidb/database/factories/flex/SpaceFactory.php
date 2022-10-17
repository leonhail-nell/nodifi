<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Space;
use Faker\Generator as Faker;

$factory->define(Space::class, function (Faker $faker) {
    return [
        'name' => $faker->name(),
    ];
});
