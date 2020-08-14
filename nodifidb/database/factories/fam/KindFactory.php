<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Kind;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Kind::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'parent_kind_id' => 0,
        'record_type' => $faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
        'deactivated_at' => $faker->dateTime()
    ];
});

$factory->afterCreating(Kind::class, function ($resource) {

    $resource->parent()->associate(Helper::makeResource('kinds'));
    $resource->children()->save(Helper::makeResource('kinds'));

    $resource->save();
});