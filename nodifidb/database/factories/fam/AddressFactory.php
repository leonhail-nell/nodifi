<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Address;
use App\Nodifi\Enum\Values\Country;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Address::class, function (Faker $faker) {
    return [
        'street_number' => $faker->randomDigit(),
        'street_name' => $faker->streetName(),
        'street_type' => $faker->streetSuffix(),
        'suburb' => $faker->randomElement(['Norwood', 'Edwardstown', 'Netley']),
        'state' => $faker->randomElement(config('values.states')),
        'postcode' => '5000',
        'country' => (string) Country::australia(),
    ];
});

$factory->state(Address::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Address::class, 'null', [])
    ->afterMakingState(Address::class, 'null', function (Address $address) {
        foreach (array_keys($address->getAttributes()) as $attribute) {
            $address->setAttribute($attribute, null);
        }
    });
