<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Asset;
use Faker\Generator as Faker;

$factory->define(Asset::class, function (Faker $faker) {
    return [
        'asset_description'     => $faker->text(100),
        'asset_value'           => $faker->randomFloat,
        'bank_account_name'     => $faker->name,
        'bank_account_number'   => $faker->bankAccountNumber,
        'bsb_number'            => $faker->bankAccountNumber,
        'being_refinanced'      => $faker->randomElement(['yes', 'no']),
        'being_sold_traded'     => $faker->randomElement(['yes', 'no']),
        'covered_by_insurance'  => $faker->randomElement(['yes', 'no']),
        'description_other'     => $faker->text(100),
        'financial_institution' => $faker->name,
        'make'                  => $faker->monthName,
        'model'                 => $faker->year(),
        'other_institution'     => $faker->name,
        'year_of_manufacture'   => $faker->year(),
    ];
});

$factory->afterMaking(Asset::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Asset::class, function ($resource, $faker) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'assets'],
        ['parent_kind_id', '<>', null],
    ]));
    $resource->address()->associate(Helper::makeResource('addresses'));

    // morphedByMany
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->people()->save(Helper::makeResource('people'));
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));
    $resource->expenses()->save(Helper::makeResource('expenses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
