<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Space;
use Faker\Generator as Faker;

$factory->define(Space::class, fn (Faker $faker) => [
    'name' => $faker->name(),
]);
