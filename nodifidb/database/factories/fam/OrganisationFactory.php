<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Organisation;
use Faker\Generator as Faker;

$factory->define(Organisation::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->numberBetween(1, 100),
        'name' => $faker->name,
    ];
});
