<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Layout;
use Faker\Generator as Faker;

$factory->define(Layout::class, fn (Faker $faker) => [
    'name' => $faker->name(),
]);
