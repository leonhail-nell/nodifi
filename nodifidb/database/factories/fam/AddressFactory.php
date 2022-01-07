<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Address::class, function (Faker $faker) {
    return [
        'street_number' => $faker->randomDigit,
        'street_name' => $faker->streetName,
        'street_type' => $faker->streetSuffix,
        'suburb' => $faker->city,
        'state' => $faker->state,
        'postcode' => $faker->postcode,
        'country' => $faker->country,
    ];
});

$factory->afterMaking(Address::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Address::class, function ($resource, $faker) {

    // belongsTo
    $resource->location()->associate(Helper::makeResource('locations'));

    // hasMany
    $resource->references()->save(Helper::makeResource('references'));
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->expenses()->save(Helper::makeResource('expenses'));
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->occupancies()->save(Helper::makeResource('occupancies'));

    // morphedByMany
    $resource->businesses()->save(Helper::makeResource('businesses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
