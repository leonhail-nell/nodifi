<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseEnum;
use App\Nodifi\Enum\Values\Frequency;
use Faker\Generator as Faker;

$factory->define(Expense::class, fn (Faker $faker) => [
    'financial_institution' => $faker->randomElement(config('values.financial_institutions')),
    'other_institution' => $faker->sentence(nbWords: 8, variableNbWords: true),
]);

$factory->state(Expense::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(Expense::class, 'living-expenses', fn () => [
    'kind_id' => ExpenseEnum::livingExpenses()->value,
    'payment_frequency' => Frequency::monthly()->value,
    'payment_amount' => 1000,
    'living_food_and_clothing' => 100,
    'living_transport' => 100,
    'living_utilities_and_rates' => 100,
    'living_lifestyle' => 100,
    'living_tv_and_communications' => 100,
    'living_child_care_fees' => 100,
    'living_family_maintenance' => 100,
    'living_insurance' => 100,
    'living_education' => 100,
    'living_other_living_expenses' => 100,
    'lender_pepper_living_description' => 'Test description',
    'lender_wisr_living_car_home_insurance' => 0,
    'lender_wisr_living_car_motorbike_registration' => 0,
    'lender_wisr_living_clothing' => 0,
    'lender_wisr_living_council_rates' => 0,
    'lender_wisr_living_entertainment' => 0,
    'lender_wisr_living_basic' => 0,
    'lender_wisr_living_household' => 0,
    'lender_wisr_living_health_insurance' => 0,
    'lender_wisr_living_petrol_maintenance' => 0,
    'lender_wisr_living_phone_internet' => 0,
    'lender_wisr_living_second_car_motorbike' => 0,
    'lender_wisr_living_transportation_other' => 0,
    'lender_wisr_living_utilities' => 0,
]);

$factory->state(Expense::class, 'mortgage-investment', fn () => [
    'kind_id' => ExpenseEnum::mortgageInvestment()->value,
    'payment_frequency' => Frequency::weekly()->value,
    'payment_amount' => 2000,
]);

$factory->state(Expense::class, 'mortgage-owner', fn () => [
    'kind_id' => ExpenseEnum::mortgageOwnerOccupied()->value,
    'payment_frequency' => Frequency::weekly()->value,
    'payment_amount' => 2000,
]);

$factory->state(Expense::class, 'renter-agent', fn () => [
    'kind_id' => ExpenseEnum::renterAgent()->value,
    'payment_frequency' => Frequency::fortnightly()->value,
    'payment_amount' => 800,
]);

$factory->state(Expense::class, 'credit-card', fn () => [
    'kind_id' => ExpenseEnum::creditCard()->value,
    'payment_frequency' => Frequency::fortnightly()->value,
    'payment_amount' => 2000,
]);

$factory->state(Expense::class, 'fuel-card', fn () => [
    'kind_id' => ExpenseEnum::fuelCard()->value,
    'payment_frequency' => Frequency::monthly()->value,
    'payment_amount' => 5860,
]);

$factory->state(Expense::class, 'fuel-card-daily-frequency', fn () => [
    'kind_id' => ExpenseEnum::fuelCard()->value,
    'payment_frequency' => Frequency::daily()->value,
    'payment_amount' => 1234,
]);

$factory
    ->state(Expense::class, 'null', fn () => [])
    ->afterMakingState(Expense::class, 'null', function (Expense $expense) {
        foreach (array_keys($expense->getAttributes()) as $attribute) {
            $expense->setAttribute($attribute, null);
        }
    });
