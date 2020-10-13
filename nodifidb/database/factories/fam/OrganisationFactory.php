<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Organisation;
use Faker\Generator as Faker;

$factory->define(Organisation::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->numberBetween(1,100),
        'name' => $faker->name
    ];
});

$factory->afterCreating(Organisation::class, function ($resource) {

    // hasMany
    $resource->themes()->save(Helper::makeResource('themes'));
    $resource->groups()->save(Helper::makeResource('groups'));
    $resource->users()->save(Helper::makeResource('users'));

    $resource->save();
});