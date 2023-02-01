<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Box;
use Faker\Generator as Faker;

$factory->define(Box::class, fn (Faker $faker) => [
    'folder' => $faker->randomNumber(), // no folder relationship yet
    'b2c_folder' => $faker->randomNumber(),
]);

$factory->state(Box::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory
    ->state(Box::class, 'null', fn () => [])
    ->afterMakingState(Box::class, 'null', function (Box $box) {
        foreach (array_keys($box->getAttributes()) as $attribute) {
            $box->setAttribute($attribute, null);
        }
    });
