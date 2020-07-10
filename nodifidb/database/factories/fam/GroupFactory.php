<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Group;
use App\User;
use Faker\Generator as Faker;

$factory->define(Group::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'slug' => $faker->slug,
        'created_by_user_id' => factory(User::class)->create()->id,
    ];
});

// $factory->afterCreating(Group::class, function ($resource) {
//     $resource->users()->save(factory(User::class)->create());

//     $resource->save();
// });