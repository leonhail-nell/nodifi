<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\FactoryHelpers;

$factory->define(User::class, function (Faker $faker) {
    return [
        'username' => $faker->unique()->userName().strval(mt_rand(1, 1000)),
        'email' => $faker->email(),
        'email_verified_at' => Date::now(),
        'password' => Hash::make('secret'),
        'remember_token' => 'yes',
    ];
});

$factory->afterCreating(User::class, function (User $user) {
    if (! $user->userSetting()->exists()) {
        $user->userSetting()->create();
    }

    if ($user->roles->isEmpty()) {
        $user->roles()->sync(['5-1']);
    }
});

$factory->state(User::class, 'active', ['active' => 1]);

$factory->state(User::class, 'inactive', ['active' => 0]);

$factory
    ->state(User::class, 'registered', [])
    ->afterCreatingState(User::class, 'registered', function (User $user) {
        $user->roles()->attach(['5-1']);
    });

$factory
    ->state(User::class, 'group-app-manager', [])
    ->afterCreatingState(User::class, 'group-app-manager', function (User $user) {
        $user->roles()->attach(['4-1', '5-1']);
    });

$factory
    ->state(User::class, 'admin', [])
    ->afterCreatingState(User::class, 'admin', function (User $user) {
        $user->roles()->attach(['1-1', '5-1']);
    });

$factory
    ->state(User::class, 'b2b', [])
    ->afterCreatingState(User::class, 'b2b', function (User $user) {
        $user->userSetting()->update(['bid' => 0, 'b2b' => 1]);
        $user->refresh();
    });

$factory
    ->state(User::class, 'b2c', [])
    ->afterCreatingState(User::class, 'b2c', function (User $user) {
        $user->userSetting()->update(['bid' => 0, 'b2b' => 0]);
        $user->refresh();
    });

$factory
    ->state(User::class, 'grouped', [])
    ->afterCreatingState(User::class, 'grouped', function (User $user) {
        $user->groups()->save(FactoryHelpers::factory('groups')->make());
    });

$factory
    ->state(User::class, 'with-connector', fn () => [])
    ->afterCreatingState(User::class, 'with-connector', function (User $user) {
        $user->ownedConnectors()->save(
            factory(Connector::class)->state('with-type')->make()
        );
    });
