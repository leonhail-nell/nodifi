<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Purchase;
use Faker\Generator as Faker;

$factory->define(Purchase::class, function (Faker $faker) {
    return [
        'purchase_price'       => $faker->randomFloat(),
        'cash_deposit'         => $faker->randomFloat(),
        'trade_in_amount'      => $faker->randomFloat(),
        'trade_in_description' => $faker->sentence(),
        'payout_amount'        => $faker->randomFloat(),
        'payout_to'            => 'some',
        'required_loan_amount' => $faker->randomFloat(),
        'description'          => $faker->sentence(),
        'condition'            => $faker->randomElement(config('values.conditions')),
        'year_of_manufacture'  => $faker->year(),
        'make'                 => $faker->word,
        'model'                => $faker->word,
        'variant'              => $faker->word,
        'vin'                  => $faker->word,
        'hin'                  => $faker->word,
        'serial_number'        => $faker->ean13,
        'engine_number'        => $faker->ean8,
        'registration_number'  => $faker->ean13,
        'registration_state'   => $faker->randomElement(config('values.states')),
        'nvic'                 => $faker->ean8,
        'transmission'         => $faker->word,
        'fuel_type'            => $faker->word,
        'body_type'            => $faker->word,
        'colour'               => $faker->randomElement(['green', 'red']),
        'odometer'             => $faker->randomDigit,
        'hours'                => $faker->randomDigit,
        'vendor_known'         => $faker->randomElement(config('values.boolean')),
        'vendor_name'          => $faker->word,
        'vendor_phone'         => $faker->phoneNumber,
    ];
});

$factory->afterMaking(Purchase::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Purchase::class, function ($resource) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'purchases'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
