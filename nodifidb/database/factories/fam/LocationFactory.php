<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Location;
use Faker\Generator as Faker;

$factory->define(Location::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'postcode' => $faker->numberBetween(1000, 9999),
        'locality' => $faker->locale,
        'state_abr' => $faker->stateAbbr,
        'country' => $faker->country,
    ];
});
