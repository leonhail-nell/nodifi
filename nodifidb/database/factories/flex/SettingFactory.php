<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Setting;
use App\Models\Flex\Block;
use Faker\Generator as Faker;

$factory->define(Setting::class, function (Faker $faker) {
    return [
        'name' => $faker->randomElement(['showLeftSideBarToggleButton', 'showLeftSideBarMinimiseButton']),
        'value' => $faker->randomDigit,
        'context' => $faker->randomElement(['component', 'layout', 'space']),
    ];
});

$factory->afterCreating(Setting::class, function($resource) {
    $resource->block()->associate(factory(Block::class)->create());

    $resource->save();
});
