<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessEnum;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Business::class, function (Faker $faker) {
    return [
        'business_legal_name' => $faker->name(),
        'abn_number' => $faker->ean8(),
        'acn_number' => $faker->ean8(),
        'business_phone_number' => $faker->phoneNumber(),
        'registered_business_name' => $faker->name(),
        'nature_of_business' => $faker->name(),
        'date_registered_abn' => $faker->date(),
        'date_registered_gst' => $faker->date(),
        'gst_registered' => $faker->randomElement(config('values.boolean')),
        'deposit_available' => $faker->randomElement(config('values.boolean')),
        'last_tax_return_available' => $faker->randomElement(config('values.boolean')),
        'cash_flow_forecast_available' => $faker->randomElement(config('values.boolean')),
    ];
});

$factory->state(Business::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory->state(Business::class, 'primary-company-business', fn () => [
    'kind_id' => BusinessEnum::company()->value,
    'business_legal_name' => 'Vianca`s Corporation',
]);

$factory->state(Business::class, 'commercial-company', fn () => [
    'kind_id' => BusinessEnum::company()->value,
]);

$factory
    ->state(Business::class, 'null', [])
    ->afterMakingState(Business::class, 'null', function (Business $business) {
        foreach (array_keys($business->getAttributes()) as $attribute) {
            $business->setAttribute($attribute, null);
        }
    });
