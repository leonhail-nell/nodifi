<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Status;
use Faker\Generator as Faker;

$factory->define(Status::class, function (Faker $faker) {
    return [
        'value' => $faker->randomElement([0, 1]),
        'is_current' => $faker->randomElement(['valid', 'dirty', 'pristine'])
    ];
});
