<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Role;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Role::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});

$factory->afterCreating(Role::class, function ($resource) {

    $resource->users()->save(Helper::makeResource('users'));

    $resource->save();
});
