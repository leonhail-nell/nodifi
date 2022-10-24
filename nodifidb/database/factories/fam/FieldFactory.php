<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Field;
use Faker\Generator as Faker;

$factory->define(Field::class, function (Faker $faker) {
    return [
        'id'          => $faker->unique()->word().'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active'      => 1,
        'resource'    => $faker->name(),
        'name'        => $faker->name(),
        'label'       => $faker->name(),
    ];
});
