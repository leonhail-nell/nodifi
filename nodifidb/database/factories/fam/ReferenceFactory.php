<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Reference;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Http\Helpers\Tests\FactoryHelpers;
use Faker\Generator as Faker;

$factory->define(Reference::class, function (Faker $faker) {
    return [
        'name'          => $faker->name,
        'business_name' => $faker->name,
        'email'         => $faker->email,
        'is_business'   => $faker->randomElement(['yes', 'no']),
        'phone'         => $faker->phoneNumber,
        'date'          => $faker->date(),
        'relationship'  => $faker->word,
    ];
});

$factory->afterCreating(Reference::class, function ($resource) {

    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->address()->associate(Helper::makeResource('addresses'));
    $resource->person()->associate(Helper::makeResource('people'));
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        'resource' => 'references'
    ]));

    // morphedByMany
    // ! [FLEX1-569]
    // $resource->parentLoans()->save(Helper::makeResource('loans'));
    $resource->parentParts()->save(FactoryHelpers::makePart('parent', 'loans'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});