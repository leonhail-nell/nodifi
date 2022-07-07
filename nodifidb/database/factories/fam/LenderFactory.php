<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Lender;
use Faker\Generator as Faker;

$factory->define(Lender::class, function (Faker $faker) {
    return [
        'name' => $faker->randomElement(['Macquarie', 'Pepper', 'First Mac', 'Now Finance']),
        'slug' => $faker->unique()->randomElement(['macquarie', 'pepper', 'first-mac', 'now-finance'])
    ];
});
