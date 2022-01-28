<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Address::class, function (Faker $faker) {
    return [
        'street_number' => $faker->randomDigit,
        'street_name' => $faker->streetName,
        'street_type' => $faker->streetSuffix,
        'suburb' => $faker->city,
        'state' => $faker->state,
        'postcode' => $faker->postcode,
        'country' => $faker->country,
    ];
});
