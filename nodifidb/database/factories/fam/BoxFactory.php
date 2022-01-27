<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Box;
use Faker\Generator as Faker;

$factory->define(Box::class, function (Faker $faker) {
    return [
        'folder_id' => $faker->randomDigit, // no folder relationshipt yet
    ];
});

$factory->afterCreating(Box::class, function ($resource, $faker) {
    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
