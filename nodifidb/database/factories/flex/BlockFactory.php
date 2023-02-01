<?php

use App\Models\Flex\Block;
use Faker\Generator as Faker;

$factory->define(Block::class, fn (Faker $faker) => [
    'order' => $faker->numberBetween(1, 10),
]);
