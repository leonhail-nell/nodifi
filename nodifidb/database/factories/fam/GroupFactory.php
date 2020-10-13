<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Group;
use App\User;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Group::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'slug' => $faker->slug,
        'active_theme_id' => $faker->unique()->numberBetween(1,100),
        'created_by_user_id' => Helper::makeResource('users')->id, // cannot be null
    ];
});

$factory->afterCreating(Group::class, function ($resource) {

    $resource->organnisation()->associate(Helper::makeResource('organisations'));

    // hasMany
    $resource->applications()->save(Helper::makeResource('applications'));
    $resource->users()->save(Helper::makeResource('users'));
    $resource->themes()->save(Helper::makeResource('themes'));

    $resource->activeTheme()->save(Helper::makeResource('themes'));

    $resource->save();
});