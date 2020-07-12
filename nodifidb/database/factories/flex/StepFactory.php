<?php

use App\Models\Flex\Step;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use Faker\Generator as Faker;

$factory->define(Step::class, function (Faker $faker) {
    return [
        'index' => $faker->numberBetween($min=1, $max=10),
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Step::class, function($resource){
    $resource->flow()->associate(factory(Flow::class)->create());
    $resource->layout()->associate(factory(Layout::class)->create());

    $resource->save();
});