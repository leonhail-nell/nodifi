<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Setting;
use Faker\Generator as Faker;

$factory->define(Setting::class, function (Faker $faker) {
    return [
        'name' => $faker->randomElement(['showLeftSideBarToggleButton', 'showLeftSideBarMinimiseButton']),
        'value' => $faker->randomDigit,
        'context' => $faker->randomElement(['component', 'layout', 'space']),
    ];
});

$factory->afterCreating(Setting::class, function ($resource) {

    // belongsTo
    $resource->block()->associate(Helper::makeResource('blocks'));

    $resource->save();
});
