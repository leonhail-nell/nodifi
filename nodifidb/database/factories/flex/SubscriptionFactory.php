<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\Subscription;
use Faker\Generator as Faker;

$factory->define(Subscription::class, fn (Faker $faker) => [
    'name' => $faker->name(),
]);
