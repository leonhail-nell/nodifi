<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\StepStatus;
use Faker\Generator as Faker;

$factory->define(StepStatus::class, function (Faker $faker) {
    return [
        'value' => $faker->randomElement(['valid', 'dirty', 'pristine']),
    ];
});

$factory->afterCreating(StepStatus::class, function ($resource) {

    // ! see note on model

    // hasManyThroughThrough (custom)
    $flowStatus = Helper::makeResource('flow-statuses');
    // $application = Helper::makeResource('applications');
    // $flowStatus->application()->associate($application);
    // $flow = Helper::makeResource('flows');
    // $flowStatus->flow()->associate($flow);
    // $flowStatus->save();

    // belongsTo
    $resource->flowStatus()->associate($flowStatus);
    $resource->step()->associate(Helper::makeResource('steps'));

    $resource->save();
});
