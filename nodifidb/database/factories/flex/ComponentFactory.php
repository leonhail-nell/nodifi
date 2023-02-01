<?php

use App\Models\Flex\Component;
use Faker\Generator as Faker;

$factory->define(Component::class, fn (Faker $faker) => [
    'name' => $faker->name(),
]);
