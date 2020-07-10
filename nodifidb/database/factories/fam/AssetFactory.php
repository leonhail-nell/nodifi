<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Asset;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Asset::class, function (Faker $faker) {
    return [
        'asset_description' => $faker->text(100),
        'asset_value' => $faker->randomFloat,
        'bank_account_name' => $faker->name,
        'bank_account_number' => $faker->bankAccountNumber,
        'bsb_number' => $faker->bankAccountNumber,
        'being_refinanced' => $faker->randomElement(['yes', 'no']),
        'being_sold_traded' => $faker->randomElement(['yes', 'no']),
        'covered_by_insurance' => $faker->randomElement(['yes', 'no']),
        'description_other' => $faker->text(100),
        'financial_institution' => $faker->name,
        'make' => $faker->monthName,
        'model' => $faker->year(),
        'other_institution' => $faker->name,
        'year_of_manufacture' => $faker->year(),
    ];
});

$factory->afterCreating(Asset::class, function ($resource, $faker) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());
    $resource->address()->associate(factory(Address::class)->create());

    $resource->save();
});
