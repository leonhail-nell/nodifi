<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Kind::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'parent_kind_id' => 0,
        'record_type' => $faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
        'deactivated_at' => $faker->dateTime()
    ];
});
