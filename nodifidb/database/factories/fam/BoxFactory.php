<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Box;
use Faker\Generator as Faker;

$factory->define(Box::class, function (Faker $faker) {
    return [
        'folder' => $faker->randomDigit(), // no folder relationship yet
        'b2c_folder' => $faker->randomDigit(),
    ];
});
