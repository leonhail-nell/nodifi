<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Setting;
use Faker\Generator as Faker;

$factory->define(Setting::class, fn (Faker $faker) => [
    'name' => $faker->randomElement(['showLeftSideBarToggleButton', 'showLeftSideBarMinimiseButton']),
    'value' => $faker->randomDigit(),
    'context' => $faker->randomElement(['component', 'layout', 'space']),
]);
