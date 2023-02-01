<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\TermGroup;
use Faker\Generator as Faker;

$factory->define(TermGroup::class, fn (Faker $faker) => [
    'slug' => $faker->slug(),
    'description' => $faker->sentence(),
]);

$factory->state(TermGroup::class, 'without-source', fn (Faker $faker) => [
    'slug' => $faker->slug(),
    'description' => $faker->sentence(),
    'source' => null,
]);
