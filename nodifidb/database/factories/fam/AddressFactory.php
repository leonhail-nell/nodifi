<?php

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Location;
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

$factory->afterCreating(Address::class, function ($resource, $faker) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->location()->associate(factory(Location::class)->create());
    $resource->save();
});
