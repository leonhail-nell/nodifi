<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\StepStatus;
use App\Models\Flex\Step;
use App\Models\Flex\FlowStatus;
use Faker\Generator as Faker;

$factory->define(StepStatus::class, function (Faker $faker) {
    return [
        'value' => $faker->randomElement(['valid', 'dirty', 'pristine']),
    ];
});

$factory->afterCreating(StepStatus::class, function($resource) {
    $resource->step()->associate(factory(Step::class)->create());
    $resource->flowStatus()->associate(factory(FlowStatus::class)->create());

    $resource->save();
});
