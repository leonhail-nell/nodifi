<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Occupancy;
use App\Models\Application\Application;
use App\Models\Application\Address;
use App\Models\Application\Person;
use Faker\Generator as Faker;

$factory->define(Occupancy::class, function (Faker $faker) {
    return [
        'start_date' => $faker->date(),
        'end_date' => $faker->date(),
        'residential_situation' => $faker->sentence(),
        'situation' => $faker->sentence(),
    ];
});

$factory->afterCreating(Occupancy::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->address()->associate(factory(Address::class)->create());
    $resource->person()->associate(factory(Person::class)->create());

    $resource->save();
});