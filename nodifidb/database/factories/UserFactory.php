<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use App\Models\Application\Group;
use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

$factory->define(User::class, fn (Faker $faker) => [
    'username' => $username = Str::random(),
    'email' => "{$username}@nodifi.test",
    'email_verified_at' => Date::now(),
    'password' => '$2y$10$FAOee1fvKCMgHXE4PW4qr.XadxCLYOBdZs6say1k36kotgtO4sWFi', // secret
    'remember_token' => 'yes',
]);

$factory->afterCreating(User::class, function (User $user) {
    if (! $user->userSetting()->exists()) {
        $user->userSetting()->create();
    }

    if ($user->roles->isEmpty()) {
        $user->roles()->sync(['5-1']);
    }
});

$factory->state(User::class, 'active', fn () => [
    'active' => 1,
]);

$factory->state(User::class, 'inactive', fn () => [
    'active' => 0,
]);

$factory
    ->state(User::class, 'registered', fn () => [])
    ->afterCreatingState(User::class, 'registered', function (User $user) {
        $user->roles()->attach(['5-1']);
    });

$factory
    ->state(User::class, 'group-app-manager', fn () => [])
    ->afterCreatingState(User::class, 'group-app-manager', function (User $user) {
        $user->roles()->attach(['4-1', '5-1']);
    });

$factory
    ->state(User::class, 'admin', fn () => [])
    ->afterCreatingState(User::class, 'admin', function (User $user) {
        $user->roles()->attach(['1-1', '5-1']);
    });

$factory
    ->state(User::class, 'b2b', fn () => [])
    ->afterCreatingState(User::class, 'b2b', function (User $user) {
        $user->userSetting()->update(['bid' => 0, 'b2b' => 1]);
        $user->refresh();
    });

$factory
    ->state(User::class, 'b2c', fn () => [])
    ->afterCreatingState(User::class, 'b2c', function (User $user) {
        $user->userSetting()->update(['bid' => 0, 'b2b' => 0]);
        $user->refresh();
    });

$factory
    ->state(User::class, 'grouped', fn () => [])
    ->afterCreatingState(User::class, 'grouped', function (User $user) {
        $user->groups()->save(factory(Group::class)->make());
    });

$factory
    ->state(User::class, 'with-connector', fn () => [])
    ->afterCreatingState(User::class, 'with-connector', function (User $user) {
        $user->ownedConnectors()->save(
            factory(Connector::class)->state('with-type')->make()
        );
    });
