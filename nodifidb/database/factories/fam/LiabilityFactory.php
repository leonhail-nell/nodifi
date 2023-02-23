<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityEnum;
use Faker\Generator as Faker;

$factory->define(Liability::class, fn (Faker $faker) => [
    'amount_financed' => $faker->randomFloat(),
    'amount_owing' => $faker->randomFloat(),
    'credit_limit' => $faker->randomFloat(),
    'description_other' => $faker->sentence(),
    'end_date' => $faker->date(),
    'financial_institution' => $faker->randomElement(config('values.financial_institutions')),
    'interest_rate' => $faker->randomFloat(),
    'liability_description' => $faker->sentence(),
    'loan_account_number' => $faker->ean8(),
    'mortgage_structure' => $faker->randomElement(config('values.mortgage_structures')),
    'other_institution' => $faker->name(),
    'to_be_paid_out' => $faker->randomElement(config('values.boolean')),
]);

$factory->state(Liability::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(Liability::class, 'mortgage-owner', fn () => [
    'kind_id' => LiabilityEnum::mortgageOwnerOccupied()->value,
    'amount_owing' => 99000,
    'to_be_paid_out' => 'No',
    'credit_limit' => 12345,
    'amount_financed' => 54321,
    'liability_description' => 'This is a test description.',
    'financial_institution' => 'Resimac',
]);

$factory->state(Liability::class, 'mortgage-investment', fn () => [
    'kind_id' => LiabilityEnum::mortgageInvestment()->value,
    'amount_owing' => 99000,
    'to_be_paid_out' => 'No',
    'credit_limit' => 12345,
    'amount_financed' => 54321,
    'liability_description' => 'This is a test description.',
    'financial_institution' => 'Resimac',
]);

$factory->state(Liability::class, 'credit-card', fn () => [
    'kind_id' => LiabilityEnum::creditCard()->value,
    'amount_owing' => 10000,
    'to_be_paid_out' => 'No',
    'credit_limit' => 12345,
    'amount_financed' => 54321,
    'liability_description' => 'This is a test description.',
    'financial_institution' => 'Resimac',
]);

$factory
    ->state(Liability::class, 'null', fn () => [])
    ->afterMakingState(Liability::class, 'null', function (Liability $liability) {
        foreach (array_keys($liability->getAttributes()) as $attribute) {
            $liability->setAttribute($attribute, null);
        }
    });
