<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Reference;
use Faker\Generator as Faker;

$factory->define(Reference::class, function (Faker $faker) {
    return [
        'name'          => $faker->name,
        'business_name' => $faker->name,
        'email'         => $faker->email,
        'is_business'   => $faker->randomElement(config('values.boolean')),
        'phone'         => $faker->phoneNumber,
        'date'          => $faker->date(),
        'relationship'  => $faker->randomElement(config('values.relationships')),
    ];
});

$factory->afterMaking(Reference::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Reference::class, function ($resource) {

    // belongsTo
    $resource->address()->associate(Helper::makeResource('addresses'));
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'references'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphedByMany
    // ! [FLEX1-569]
    // $resource->parentLoans()->save(Helper::makeResource('loans'));
    $resource->parentParts()->save(Helper::makePart('parent', 'loans'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
