<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\FlowStatus;
use Faker\Generator as Faker;

$factory->define(FlowStatus::class, function (Faker $faker) {
    return [
        'current_step' => $faker->randomDigit,
    ];
});

$factory->afterCreating(FlowStatus::class, function ($resource) {

    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->flow()->associate(Helper::makeResource('flows'));

    // hasMany
    $resource->stepStatuses()->save(Helper::makeResource('step-statuses'));

    $resource->save();
});
