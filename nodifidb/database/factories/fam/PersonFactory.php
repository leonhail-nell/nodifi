<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Person;
use Faker\Generator as Faker;

$factory->define(Person::class, function (Faker $faker) {
    return [
        'first_name'                       => $faker->firstName,
        'middle_name'                      => $faker->lastName,
        'last_name'                        => $faker->lastName,
        'date_of_birth'                    => $faker->date(),
        'marital_status'                   => $faker->randomElement(['single', 'married', 'divorced']),
        'number_of_dependants'             => 0,
        'age_of_dependants'                => $faker->randomDigit,
        'mobile_phone'                     => $faker->phoneNumber,
        'other_phone'                      => $faker->phoneNumber,
        'email'                            => $faker->unique()->safeEmail,
        'primary_country_of_citizenship'   => $faker->country,
        'secondary_country_of_citizenship' => $faker->country,
        'visa_expiry_date'                 => $faker->date(),
        'previous_bankrupt'                => $faker->randomElement(['yes', 'no']),
        'bankruptcy_status'                => $faker->randomElement(['n/a', 'in progress']),
        'bankruptcy_declared_date'         => $faker->date(),
        'bankruptcy_discharge_date'        => $faker->date(),
        'medicare_number'                  => $faker->ean13,
        'drivers_licence_state'            => $faker->state,
        'drivers_licence_number'           => $faker->ean8,
        'drivers_licence_card_number'      => $faker->isbn13,
        'drivers_licence_expiry'           => $faker->date(),
        'passport_number'                  => $faker->isbn13,
        'passport_expiry'                  => $faker->date(),
        'gender'                           => $faker->randomElement(['Male', 'Female']),
        'credit_status'                    => $faker->word,
        'visa'                             => $faker->ean8,
    ];
});

$factory->state(Person::class, 'unsure-credit', function (Faker $faker) {
    return [
        'credit_status' => 'Unsure',
    ];
});

$factory->state(Person::class, 'paid-infringements', function (Faker $faker) {
    return [
        'credit_status' => 'Paid Infringements',
    ];
});
