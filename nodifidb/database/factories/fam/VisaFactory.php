<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Visa;
use Faker\Generator as Faker;

$factory->define(Visa::class, function (Faker $faker) {
    return [
        'subclass' => $faker->name(),
        'name' => $faker->name(),
        'home_affairs_url' => $faker->slug(),
    ];
});
