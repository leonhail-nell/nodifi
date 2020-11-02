<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Expense;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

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

$factory->afterMaking(Expense::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Expense::class, function ($resource) {

    // belongsTo
    $resource->address()->associate(Helper::makeResource('addresses'));
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'expenses'],
        ['parent_kind_id', '<>', null]
    ]));

    // morphedByMany
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->people()->save(Helper::makeResource('people'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));

    // morphToMany
    $resource->assets()->save(Helper::makeResource('assets'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
