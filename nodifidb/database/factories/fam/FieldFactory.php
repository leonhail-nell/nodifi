<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Field;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Field::class, fn (Faker $faker) => [
    'id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
    'active' => 1,
    'resource' => $faker->name(),
    'name' => $faker->name(),
    'label' => $faker->name(),
]);
