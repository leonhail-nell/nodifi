<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\User;
use App\Role;
use App\Models\Application\Application;
use Faker\Generator as Faker;

$factory->define(User::class, function (Faker $faker) {
    return [
        'username' => $faker->userName,
        'email' => $faker->email,
        'email_verified_at' => $faker->dateTime(),
        'password' => $faker->password,
        'remember_token' => 'yes',
    ];
});

$factory->afterCreating(User::class, function ($resource) {
    $resource->role()->associate(factory(Role::class)->create());
    $resource->save();
});
