<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers;
use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Hash;

$factory->define(User::class, function (Faker $faker) {
    return [
        'username' => $faker->unique()->userName.strval(mt_rand(1, 1000)),
        'email' => $faker->email,
        'email_verified_at' => $faker->dateTime(),
        'password' => Hash::make('secret'),
        'remember_token' => 'yes',
    ];
});

$factory->state(User::class, 'active', ['active' => 1]);

$factory->state(User::class, 'inactive', ['active' => 0]);

$factory
    ->state(User::class, 'b2b', [])
    ->afterCreatingState(User::class, 'b2b', function (User $user) {
        $user->userSetting()->create(['bid' => 0, 'b2b' => 1]);
    });

$factory
    ->state(User::class, 'b2c', [])
    ->afterCreatingState(User::class, 'b2c', function (User $user) {
        $user->userSetting()->create(['bid' => 0, 'b2b' => 0]);
    });

$factory
    ->state(User::class, 'grouped', [])
    ->afterCreatingState(User::class, 'grouped', function (User $user) {
        $user->groups()->save(FactoryHelpers::factory('groups')->make());
    });

$factory
    ->state(User::class, 'b2b', [])
    ->afterCreatingState(User::class, 'b2b', function (User $user) {
        $user->userSetting()->create(['b2b' => 1]);
    });

$factory
    ->state(User::class, 'grouped', [])
    ->afterCreatingState(User::class, 'grouped', function (User $user) {
        $user->groups()->save(FactoryHelpers::factory('groups')->make());
    });
