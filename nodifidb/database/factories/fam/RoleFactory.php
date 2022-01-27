<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Role;
use Faker\Generator as Faker;

$factory->define(Role::class, function (Faker $faker) {
    return [
        'id'   => $faker->unique()->word.'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'name' => $faker->name,
    ];
});
