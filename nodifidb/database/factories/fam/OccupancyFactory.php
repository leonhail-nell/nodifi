<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Occupancy;
use Faker\Generator as Faker;

$factory->define(Occupancy::class, function (Faker $faker) {
    return [
        'start_date' => $faker->date(),
        'end_date' => $faker->date(),
        'residential_situation' => $faker->sentence(),
        'occupancy_situation' => $faker->randomElement(['Current', 'Previous']),
        'estimated_term_in_months' => mt_rand(1, 12),
    ];
});

$factory->afterMaking(Occupancy::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Occupancy::class, function ($resource) {

    // belongsTo
    $resource->address()->associate(Helper::makeResource('addresses'));
    $resource->person()->associate(Helper::makeResource('people'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
