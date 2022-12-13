<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Occupancy;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;

$factory->define(Occupancy::class, function (Faker $faker) {
    return [
        'start_date' => $faker->date(),
        'end_date' => $faker->date(),
        'residential_situation' => 'Mortgage - Owner Occupied',
        'occupancy_situation' => $faker->randomElement(['Current', 'Previous']),
        'estimated_term_in_months' => mt_rand(1, 12),
        'lender_pepper_is_mailing_residential' => 1,
    ];
});

$factory->state(Occupancy::class, 'owner-occupied', function (Faker $faker) {
    return [
        'residential_situation' => 'Mortgage - Owner Occupied',
        'residential_category' => 'Owner Occupied',
    ];
});

$factory->state(Occupancy::class, 'renting-agent', function (Faker $faker) {
    return [
        'residential_situation' => 'Renter - Agent',
        'residential_category' => 'Renting',
    ];
});

$factory->state(Occupancy::class, 'current', function (Faker $faker) {
    return [
        'start_date' => Date::now()->subDays(30),
        'end_date' => null,
        'occupancy_situation' => 'Current',
        'residential_situation' => 'Mortgage - Owner Occupied',
    ];
});

$factory->state(Occupancy::class, 'previous', function (Faker $faker) {
    return [
        'start_date' => Date::now()->subDays(30),
        'end_date' => Date::now()->subDay(),
        'occupancy_situation' => 'Previous',
    ];
});

$factory->state(Occupancy::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Occupancy::class, 'null', [])
    ->afterMakingState(Occupancy::class, 'null', function (Occupancy $occupancy) {
        foreach (array_keys($occupancy->getAttributes()) as $attribute) {
            $occupancy->setAttribute($attribute, null);
        }
    });
