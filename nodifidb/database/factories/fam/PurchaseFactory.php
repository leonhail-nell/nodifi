<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Purchase;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Purchase::class, function (Faker $faker) {
    return [
        'purchase_price' => $faker->randomFloat(),
        'cash_deposit' => $faker->randomFloat(),
        'trade_in_amount' => $faker->randomFloat(),
        'trade_in_description' => $faker->sentence(),
        'payout_amount' => $faker->randomFloat(),
        'payout_to' => 'some',
        'required_loan_amount' => $faker->randomFloat(),
        'description' => $faker->sentence(),
        'condition' => $faker->sentence(),
        'year_of_manufacture' => $faker->year(),
        'make' => $faker->word,
        'model' => $faker->word,
        'variant' => $faker->word,
        'vin' => $faker->word,
        'hin' => $faker->word,
        'serial_number' => $faker->ean13,
        'engine_number' => $faker->ean8,
        'registration_number' => $faker->ean13,
        'registration_state' => $faker->state,
        'nvic' => $faker->ean8,
        'transmission' => $faker->word,
        'fuel_type' => $faker->word,
        'body_type' => $faker->word,
        'colour' => $faker->randomElement(['green', 'red']),
        'odometer' => $faker->randomDigit,
        'hours' => $faker->randomDigit,
    ];
});

$factory->afterCreating(Liability::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());

    $resource->save();
});
