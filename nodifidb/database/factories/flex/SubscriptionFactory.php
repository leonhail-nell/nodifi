<?php

use App\Models\Flex\Subscription;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Subscription::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});


$factory->afterCreating(Subscription::class, function ($resource) {

    // belongsToMany
    $resource->blocks()->save(Helper::makeResource('blocks'));

    $resource->save();
});
