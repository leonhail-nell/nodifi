<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Liability;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Liability::class, function (Faker $faker) {
    return [
        'amount_financed' => $faker->randomFloat(),
        'amount_owing' => $faker->randomFloat(),
        'credit_limit' => $faker->randomFloat(),
        'description_other' => $faker->sentence(),
        'end_date' => $faker->date(),
        'financial_institution' => $faker->name,
        'interest_rate' => $faker->randomFloat(),
        'liability_description' => $faker->sentence(),
        'loan_account_number' => $faker->ean8,
        'mortgage_structure' => $faker->sentence(),
        'other_institution' => $faker->name,
        'to_be_paid_out' => $faker->randomElement(['yes', 'no']),
    ];
});

$factory->afterCreating(Liability::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());

    $resource->save();
});
