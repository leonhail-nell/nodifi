<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Assister;
use Faker\Generator as Faker;

$factory->define(Assister::class, function (Faker $faker) {
    return [
        'id'   => $faker->numberBetween(1, 100),
        'name' => $faker->name,
        'slug' => $faker->slug
    ];
});
