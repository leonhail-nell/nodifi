<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Business;
use Faker\Generator as Faker;

$factory->define(Business::class, function (Faker $faker) {
    return [
        'business_legal_name'          => $faker->name,
        'abn_number'                   => $faker->ean8,
        'acn_number'                   => $faker->ean8,
        'business_phone_number'        => $faker->phoneNumber,
        'registered_business_name'     => $faker->name,
        'nature_of_business'           => $faker->name,
        'date_registered_abn'          => $faker->date(),
        'date_registered_gst'          => $faker->date(),
        'gst_registered'               => $faker->randomElement(['yes', 'no']),
        'deposit_available'            => $faker->randomElement(['yes', 'no']),
        'last_tax_return_available'    => $faker->randomElement(['yes', 'no']),
        'cash_flow_forecast_available' => $faker->randomElement(['yes', 'no']),
    ];
});

$factory->afterMaking(Business::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Business::class, function ($resource) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'businesses'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphedByMany
    $resource->addresses()->save(Helper::makeResource('addresses'));
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));
    $resource->expenses()->save(Helper::makeResource('expenses'));

    // ! [FLEX1-569]
    // $resource->people()->save(Helper::makeResource('people'));
    // $resource->businesses()->save(Helper::makeResource('businesses'));
    // $resource->parentBusinesses()->save(Helper::makeResource('businesses'));
    // $resource->parentLoans()->save(Helper::makeResource('loans'));
    $resource->parentParts()->save(FactoryHelpers::makePart('parent', 'loans'));
    $resource->childParts()->save(FactoryHelpers::makePart('child', 'businesses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
