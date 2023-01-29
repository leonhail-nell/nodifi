<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Event;
use Faker\Generator as Faker;

$factory->define(Event::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->numberBetween(40, 80),
        'name' => $faker->name(),
    ];
});
