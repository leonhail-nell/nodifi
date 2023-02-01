<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Assister;
use Faker\Generator as Faker;

$factory->define(Assister::class, fn (Faker $faker) => [
    'name' => $faker->name(),
    'slug' => $faker->slug(),
]);
