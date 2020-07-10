<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Box;
use App\Models\Application\Application;
use Faker\Generator as Faker;

$factory->define(Box::class, function (Faker $faker) {
    return [
        'folder_id' => $faker->randomDigit, // no folder relationshipt yet
    ];
});

$factory->afterCreating(Box::class, function ($resource, $faker) {
    $resource->application()->associate(factory(Application::class)->create());

    $resource->save();
});
