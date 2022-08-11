<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Expense;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Expense::class, function (Faker $faker) {
    return [
        'expense_group'                => $faker->randomElement(config('values.expense_groups')),
        'payment_amount'               => $faker->randomFloat(),
        'payment_frequency'            => $faker->randomElement(config('values.frequencies')),
        'financial_institution'        => $faker->randomElement(config('values.financial_institutions')),
        'other_institution'            => "Must be filled if Financial Institution is 'Other'",
        'to_be_paid_out'               => $faker->randomElement(config('values.boolean')),
        'living_food_and_clothing'     => $faker->randomFloat(),
        'living_transport'             => $faker->randomFloat(),
        'living_utilities_and_rates'   => $faker->randomFloat(),
        'living_lifestyle'             => $faker->randomFloat(),
        'living_tv_and_communications' => $faker->randomFloat(),
        'living_child_care_fees'       => $faker->randomFloat(),
        'living_family_maintenance'    => $faker->randomFloat(),
        'living_insurance'             => $faker->randomFloat(),
        'living_education'             => $faker->randomFloat(),
        'living_other_living_expenses' => $faker->randomFloat(),
    ];
});

$factory->state(Expense::class, 'living-expenses', fn () => [
    'kind_id' => '11-16',
    'payment_frequency' => 'Monthly',
    'payment_amount' => 1000,
    'living_food_and_clothing'     => 100,
    'living_transport'             => 100,
    'living_utilities_and_rates'   => 100,
    'living_lifestyle'             => 100,
    'living_tv_and_communications' => 100,
    'living_child_care_fees'       => 100,
    'living_family_maintenance'    => 100,
    'living_insurance'             => 100,
    'living_education'             => 100,
    'living_other_living_expenses' => 100
]);

$factory->state(Expense::class, 'mortgage-investment', fn () => [
    'kind_id' => '11-30',
    'payment_frequency' => 'Weekly',
    'payment_amount' => 2000
]);

$factory->state(Expense::class, 'credit-card', fn () => [
    'kind_id' => '11-11',
    'payment_frequency' => 'Fortnightly',
    'payment_amount' => 2000
]);

$factory->state(Expense::class, 'renter-agent', fn () => [
    'kind_id' => '11-8',
    'payment_frequency' => 'Monthly',
    'payment_amount' => 4520
]);

$factory->state(Expense::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Expense::class, 'null', [])
    ->afterMakingState(Expense::class, 'null', function (Expense $expense) {
        foreach (array_keys($expense->getAttributes()) as $attribute) {
            $expense->setAttribute($attribute, null);
        }
    });
