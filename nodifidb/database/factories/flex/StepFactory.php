<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Step;
use Faker\Generator as Faker;

$factory->define(Step::class, fn (Faker $faker) => [
    'index' => $faker->numberBetween(1, 10),
    'name' => $faker->name(),
]);
