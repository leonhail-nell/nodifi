<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Theme;
use Faker\Generator as Faker;

$factory->define(Theme::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->numberBetween(1,100),
        'organisationid' => $faker->unique()->numberBetween(1,100),
        'name' => $faker->name
    ];
});