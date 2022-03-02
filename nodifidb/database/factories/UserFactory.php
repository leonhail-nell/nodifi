<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Hash;

$factory->define(User::class, function (Faker $faker) {
    return [
        'username' => $faker->unique()->userName.strval(mt_rand(1, 1000)),
        'email' => $faker->email,
        'email_verified_at' => $faker->dateTime(),
        'password' => Hash::make($faker->password),
        'remember_token' => 'yes',
    ];
});

$factory->afterCreating(User::class, function (User $user) {
    if (! $user->userSetting) {
        $user->userSetting()->create();
    }

    if ($user->roles->isEmpty()) {
        $user->roles()->sync(['5-1']);
    }
});

$factory->state(User::class, 'active', [
    'active' => 1,
]);

$factory->state(User::class, 'inactive', [
    'active' => 0,
]);

$factory
    ->state(User::class, 'registered', [])
    ->afterCreatingState(User::class, 'registered', fn (User $user) => $user->roles()->sync(['5-1']));
