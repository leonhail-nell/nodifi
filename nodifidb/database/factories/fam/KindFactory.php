<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Kind;
use Faker\Generator as Faker;

$factory->define(Kind::class, fn (Faker $faker) => [
    'id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
    'active' => 1,
    'name' => $faker->name(),
    'parent_kind_id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
    'resource' => $faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
    'deactivated_at' => $faker->dateTime(),
]);
