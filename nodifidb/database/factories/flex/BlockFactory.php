<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Block;
use Faker\Generator as Faker;

$factory->define(Block::class, function (Faker $faker) {
    return [
        'order' => $faker->numberBetween($min = 1, $max = 10),
    ];
});

$factory->afterCreating(Block::class, function ($resource) {

    // hasMany
    $resource->settings()->save(Helper::makeResource('settings'));

    // belongsTo
    $resource->step()->associate(Helper::makeResource('steps'));
    $resource->component()->associate(Helper::makeResource('components'));
    $resource->space()->associate(Helper::makeResource('spaces'));

    // belongsToMany
    $resource->subscriptions()->save(Helper::makeResource('subscriptions'));

    $resource->save();
});
