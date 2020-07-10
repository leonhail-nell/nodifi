<?php

use App\Models\Flex\Block;
use App\Models\Flex\Step;
use App\Models\Flex\Component;
use App\Models\Flex\Space;
use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Block::class, function (Faker $faker) {
    return [
        'order' => $faker->numberBetween($min=1, $max=10)
    ];
});

$factory->afterCreating(Block::class, function($resource){
    $resource->step()->associate(factory(Step::class)->create());
    $resource->component()->associate(factory(Component::class)->create());
    $resource->space()->associate(factory(Space::class)->create());

    $resource->save();
});
