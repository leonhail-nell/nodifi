<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Kind::class, function (Faker $faker) {
    return [
        'id'             => $faker->unique()->word().'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active'         => 1,
        'name'           => $faker->name(),
        'parent_kind_id' => $faker->unique()->word().'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'resource'       => $faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
        'deactivated_at' => $faker->dateTime(),
    ];
});
