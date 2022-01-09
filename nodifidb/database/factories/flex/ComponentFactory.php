<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Component;
use Faker\Generator as Faker;

$factory->define(Component::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Component::class, function ($resource) {

    // hasMany
    $resource->blocks()->save(Helper::makeResource('blocks'));

    $resource->save();
});
