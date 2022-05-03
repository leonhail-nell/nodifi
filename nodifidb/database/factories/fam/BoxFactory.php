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

$factory
    ->state(Box::class, 'null', [])
    ->afterMakingState(Box::class, 'null', function (Box $box) {
        foreach (array_keys($box->getAttributes()) as $attribute) {
            $box->setAttribute($attribute, null);
        }
    });
