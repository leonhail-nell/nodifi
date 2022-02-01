<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Group;
use Faker\Generator as Faker;

$factory->define(Application::class, function (Faker $faker) {
    return [];
});

$factory->state(Application::class, 'guest', [
    'owner_user_id' => null,
]);

$factory->state(Application::class, 'owned', function () {
    return [
        'owner_user_id' => factory(Resources::getClass('users')),
    ];
});

$factory->afterMaking(Application::class, function ($resource) {
    if (! $resource->group_id) {
        $resource->group()->associate(Group::first());
    }
});
