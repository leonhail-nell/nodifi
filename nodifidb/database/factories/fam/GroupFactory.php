<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Group;
use Faker\Generator as Faker;

$factory->define(Group::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'slug' => $faker->slug,
        'active_theme_id' => $faker->unique()->numberBetween(1, 100),
    ];
});
