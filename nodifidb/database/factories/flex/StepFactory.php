<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Step;
use Faker\Generator as Faker;

$factory->define(Step::class, function (Faker $faker) {
    return [
        'index' => $faker->numberBetween($min = 1, $max = 10),
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Step::class, function ($resource) {

    // hasMany
    $resource->blocks()->save(Helper::makeResource('blocks'));
    $resource->statuses()->save(Helper::makeResource('step-statuses'));

    // belongsTo
    $resource->flow()->associate(Helper::makeResource('flows'));
    $resource->layout()->associate(Helper::makeResource('layouts'));

    $resource->save();
});
