<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Box;
use Faker\Generator as Faker;

$factory->define(Box::class, function (Faker $faker) {
    return [
        'folder_id' => $faker->randomDigit, // no folder relationshipt yet
    ];
});
