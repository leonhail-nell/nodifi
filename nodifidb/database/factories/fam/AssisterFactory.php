<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Assister;
use Faker\Generator as Faker;

$factory->define(Assister::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'slug' => 'nod-'.$faker->name,
    ];
});
