<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Role;
use Faker\Generator as Faker;

$factory->define(Role::class, fn (Faker $faker) => [
    'name' => $faker->name(),
]);
