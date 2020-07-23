<?php

use App\Models\Flex\Component;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Component::class, function (Faker $faker) {
    return [
        'name' => $faker->name
    ];
});

$factory->afterCreating(Component::class, function($resource) {

    // hasMany
    $resource->blocks()->save(Helper::makeResource('blocks'));

    $resource->save();
});
