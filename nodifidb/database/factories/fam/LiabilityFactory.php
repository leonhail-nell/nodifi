<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Liability;
use Faker\Generator as Faker;

$factory->define(Liability::class, function (Faker $faker) {
    return [
        'amount_financed'       => $faker->randomFloat(),
        'amount_owing'          => $faker->randomFloat(),
        'credit_limit'          => $faker->randomFloat(),
        'description_other'     => $faker->sentence(),
        'end_date'              => $faker->date(),
        'financial_institution' => $faker->randomElement(config('values.financial_institutions')),
        'interest_rate'         => $faker->randomFloat(),
        'liability_description' => $faker->sentence(),
        'loan_account_number'   => $faker->ean8,
        'mortgage_structure'    => $faker->randomElement(config('values.mortgage_structures')),
        'other_institution'     => $faker->name,
        'to_be_paid_out'        => $faker->randomElement(['yes', 'no']),
    ];
});

$factory->afterMaking(Liability::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Liability::class, function ($resource) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'liabilities'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphedByMany
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->people()->save(Helper::makeResource('people'));

    // morphedToMany
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->expenses()->save(Helper::makeResource('expenses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
