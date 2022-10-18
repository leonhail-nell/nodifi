<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Term;
use Faker\Generator as Faker;

$factory->define(Term::class, function (Faker $faker) {
    return [
        'slug' => $faker->slug(),
        'description' => $faker->sentence(),
        'content' => $faker->sentence(),
    ];
});
