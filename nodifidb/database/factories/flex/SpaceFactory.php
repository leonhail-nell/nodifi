<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Space;
use Faker\Generator as Faker;

$factory->define(Space::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Space::class, function ($resource) {

    // hasMany
    $resource->blocks()->save(Helper::makeResource('blocks'));

    // belongsToMany
    $resource->layouts()->save(Helper::makeResource('layouts'));

    $resource->save();
});
