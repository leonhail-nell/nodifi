<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Organisation;
use Faker\Generator as Faker;

$factory->define(Organisation::class, function (Faker $faker) {
    return [
        'id' => time(),
        'name' => $faker->name(),
    ];
});

$factory
    ->state(Organisation::class, 'null', [])
    ->afterMakingState(Organisation::class, 'null', function (Organisation $organisation) {
        foreach (array_keys($organisation->getAttributes()) as $attribute) {
            $organisation->setAttribute($attribute, null);
        }
    });
