<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Address::class, function (Faker $faker) {
    return [
        'street_number' => $faker->randomDigit(),
        'street_name' => $faker->streetName(),
        'street_type' => $faker->streetSuffix(),
        'suburb' => $faker->randomElement(['Norwood', 'Edwardstown', 'Netley']),
        'state' => 'South Australia',
        'postcode' => '5000',
        'country' => 'Australia',
    ];
});

$factory
    ->state(Address::class, 'null', [])
    ->afterMakingState(Address::class, 'null', function (Address $address) {
        foreach (array_keys($address->getAttributes()) as $attribute) {
            $address->setAttribute($attribute, null);
        }
    });
