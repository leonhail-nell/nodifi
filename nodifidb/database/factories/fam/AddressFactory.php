<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Country;
use Faker\Generator as Faker;

$factory->define(Address::class, fn (Faker $faker) => [
    'street_number' => $faker->randomDigit(),
    'street_name' => $faker->streetName(),
    'street_type' => $faker->streetSuffix(),
    'suburb' => $faker->randomElement(['Norwood', 'Edwardstown', 'Netley']),
    'state' => 'South Australia',
    'postcode' => '5000',
    'country' => (string) Country::australia(),
]);

$factory->state(Address::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory
    ->state(Address::class, 'null', fn () => [])
    ->afterMakingState(Address::class, 'null', function (Address $address) {
        foreach (array_keys($address->getAttributes()) as $attribute) {
            $address->setAttribute($attribute, null);
        }
    });
