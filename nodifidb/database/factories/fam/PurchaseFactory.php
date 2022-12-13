<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Purchase;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Purchase::class, function (Faker $faker) {
    return [
        'purchase_known' => $faker->randomElement(['Yes', 'No']),
        'purchase_price' => $faker->randomFloat(),
        'cash_deposit' => $faker->randomFloat(),
        'trade_in_amount' => $faker->randomFloat(),
        'trade_in_description' => $faker->sentence(),
        'payout_amount' => $faker->randomFloat(),
        'payout_to' => 'some',
        'required_loan_amount' => $faker->randomFloat(),
        'description' => $faker->sentence(),
        'condition' => $faker->randomElement(config('values.conditions')),
        'year_of_manufacture' => $faker->year(),
        'make' => $faker->word(),
        'make_code' => $faker->word(),
        'model' => $faker->word(),
        'model_code' => $faker->word(),
        'variant' => $faker->word(),
        'variant_code' => $faker->word(),
        'vin' => $faker->word(),
        'hin' => $faker->word(),
        'serial_number' => $faker->ean13(),
        'engine_number' => $faker->ean8(),
        'registration_number' => $faker->ean13(),
        'registration_state' => $faker->randomElement(config('values.states')),
        'nvic' => $faker->ean8(),
        'transmission' => $faker->word(),
        'fuel_type' => $faker->word(),
        'body_type' => $faker->word(),
        'colour' => $faker->randomElement(['green', 'red']),
        'odometer' => $faker->randomDigit(),
        'hours' => $faker->randomDigit(),
        'vendor_known' => $faker->randomElement(config('values.boolean')),
        'vendor_name' => $faker->word(),
        'vendor_phone' => $faker->e164PhoneNumber(),
        'build_date' => $faker->date(),
        'compliance_date' => $faker->date(),
    ];
});

$factory->state(Purchase::class, 'consumer-individual', function (Faker $faker) {
    return [
        'kind_id' => '9-2',
        'purchase_price' => 55000,
        'cash_deposit' => 10000,
        'trade_in_amount' => 5000,
        'trade_in_description' => 'Ford Ranger',
        'payout_amount' => 2000,
        'payout_to' => $faker->name(),
        'required_loan_amount' => 42000,
        'description' => $faker->sentence(),
        'condition' => 'New',
        'year_of_manufacture' => 2021,
        'make' => 'HONDA',
        'model' => 'CR-V',
        'variant' => 'VTi (2WD) 5 SEATS',
        'nvic' => '07T421',
        'vendor_known' => 'No',
        'vin' => 'similique',
        'engine_number' => 19192376,
        'registration_number' => 25679724,
        'registration_state' => 'South Australia',
        'compliance_date' => '2022-02-20',
        'colour' => 'red',
        'odometer' => 45000,
    ];
});

$factory->state(Purchase::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Purchase::class, 'null', [])
    ->afterMakingState(Purchase::class, 'null', function (Purchase $purchase) {
        foreach (array_keys($purchase->getAttributes()) as $attribute) {
            $purchase->setAttribute($attribute, null);
        }
    });
