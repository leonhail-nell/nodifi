<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Occupancy;
use Faker\Generator as Faker;

$factory->define(Occupancy::class, function (Faker $faker) {
    return [
        'start_date' => $faker->date(),
        'end_date' => $faker->date(),
        'residential_situation' => $faker->sentence(),
        'occupancy_situation' => $faker->randomElement(['Current', 'Previous']),
        'estimated_term_in_months' => mt_rand(1, 12),
    ];
});

$factory->state(Occupancy::class, 'current', [
    'occupancy_situation' => 'Current',
]);

$factory->state(Occupancy::class, 'previous', [
    'occupancy_situation' => 'Previous',
]);
