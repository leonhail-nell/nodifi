<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\FlowStatus;
use App\Models\Flex\Flow;
use App\Models\Application\Application;
use Faker\Generator as Faker;

$factory->define(FlowStatus::class, function (Faker $faker) {
    return [
        'current_step' => $faker->randomDigit,
    ];
});

$factory->afterCreating(FlowStatus::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->flow()->associate(factory(Flow::class)->create());

    $resource->save();
});