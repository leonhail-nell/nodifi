<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Expense;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Expense::class, function (Faker $faker) {
    return [
        'lead_expense_type' => $faker->name,
        'expense_group' => $faker->name,
        'payment_amount' => $faker->randomFloat(),
        'payment_frequency' => $faker->randomElement(['yearly', 'bi-annual', 'quarterly', 'monthly']),
        'financial_institution' => $faker->name,
        'other_institution' => $faker->name,
        'to_be_paid_out' => $faker->randomElement(['yes', 'no']),
        'living_food_and_clothing' => $faker->randomFloat(),
        'living_transport' => $faker->randomFloat(),
        'living_utilities_and_rates' => $faker->randomFloat(),
        'living_lifestyle' => $faker->randomFloat(),
        'living_tv_and_communications' => $faker->randomFloat(),
        'living_child_care_fees' => $faker->randomFloat(),
        'living_family_maintenance' => $faker->randomFloat(),
        'living_insurance' => $faker->randomFloat(),
        'living_education' => $faker->randomFloat(),
        'living_other_living_expenses' => $faker->randomFloat(),
    ];
});

$factory->afterCreating(Expense::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());
    $resource->address()->associate(factory(Address::class)->create());

    $resource->save();
});
