<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Theme;
use Faker\Generator as Faker;

$factory->define(Theme::class, function (Faker $faker) {
    return [
        'id' => time(),
        'name' => $faker->name(),
        'slug' => $faker->name(),
    ];
});
