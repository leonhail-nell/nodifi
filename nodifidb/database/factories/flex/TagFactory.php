<?php

use App\Models\Flex\Tag;
use Faker\Generator as Faker;

$factory->define(Tag::class, fn (Faker $faker) => [
    'name' => $faker->slug(),
]);

$factory->state(Tag::class, 'invite', fn () => [
    'name' => 'invite',
]);
