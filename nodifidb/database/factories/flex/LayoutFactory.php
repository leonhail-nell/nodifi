<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Layout;
use Faker\Generator as Faker;

$factory->define(Layout::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Layout::class, function ($resource) {

    // hasMany
    $resource->steps()->save(Helper::makeResource('steps'));

    // belongsToMany
    $resource->spaces()->save(Helper::makeResource('spaces'));

    $resource->save();
});
