<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\User;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(User::class, function (Faker $faker) {
    return [
        'username' => $faker->unique()->userName,
        'email' => $faker->email,
        'email_verified_at' => $faker->dateTime(),
        'password' => $faker->password,
        'remember_token' => 'yes',
    ];
});

$factory->afterCreating(User::class, function ($resource) {
    $resource->createdApplications()->save(Helper::makeResource('applications'));
    $resource->applications()->save(Helper::makeResource('applications'));
    $resource->role()->associate(Helper::makeResource('roles'));
    $resource->groups()->save(Helper::makeResource('groups'));

    $resource->save();
});
