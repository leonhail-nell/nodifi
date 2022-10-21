<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\TermGroup;
use Faker\Generator as Faker;

$factory->define(TermGroup::class, function (Faker $faker) {
    return [
        'slug' => $faker->slug(),
        'description' => $faker->sentence(),
    ];
});

$factory->state(TermGroup::class, 'without-source', function (Faker $faker) {
    return [
        'slug' => $faker->slug(),
        'description' => $faker->sentence(),
        'source' => null,
    ];
});
