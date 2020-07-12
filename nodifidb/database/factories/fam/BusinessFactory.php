<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Business;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Business::class, function (Faker $faker) {
    return [
        'business_legal_name' => $faker->name,
        'abn_number' => $faker->ean8,
        'acn_number' => $faker->ean8,
        'business_phone_number' => $faker->phoneNumber,
        'registered_business_name' => $faker->name,
        'nature_of_business' => $faker->name,
        'date_registered_abn' => $faker->date(),
        'date_registered_gst' => $faker->date(),
        'gst_registered' => $faker->randomElement(['yes', 'no']),
        'deposit_available' => $faker->randomElement(['yes', 'no']),
        'last_tax_return_available' => $faker->randomElement(['yes', 'no']),
        'cash_flow_forecast_available' => $faker->randomElement(['yes', 'no']),
    ];
});

$factory->afterCreating(Business::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());

    $resource->save();
});