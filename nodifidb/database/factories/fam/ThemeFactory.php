<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Theme;
use Faker\Generator as Faker;

$factory->define(Theme::class, fn (Faker $faker) => [
    'id' => time(),
    'name' => $faker->name(),
    'slug' => $faker->name(),
]);
