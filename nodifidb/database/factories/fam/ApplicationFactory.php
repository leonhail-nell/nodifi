<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Group;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Application::class, function (Faker $faker) {
    return [
        'guid' => $faker->uuid,
        'group_id' => factory(Group::class),
        'owner_user_id' => null,
    ];
});

$factory->state(Application::class, 'guest', [
    'owner_user_id' => null,
]);

$factory->state(Application::class, 'owned', function () {
    return [
        'owner_user_id' => factory(Resources::getClass('users')),
    ];
});

$factory
    ->state(Application::class, 'with-address', [])
    ->afterCreatingState(Application::class, 'with-address', function (Application $application) {
        $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );
    });
