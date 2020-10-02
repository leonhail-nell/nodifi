<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Kind;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Kind::class, function (Faker $faker) {
    return [
        'id'             => $faker->unique()->word . '-' . strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'name'           => $faker->name,
        'parent_kind_id' => $faker->unique()->word . '-' . strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'resource'       => $faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
        'deactivated_at' => $faker->dateTime()
    ];
});

$factory->afterCreating(Kind::class, function ($resource) {

    $resource->loans()->save(Helper::makeResource('loans'));
    $resource->people()->save(Helper::makeResource('people'));
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->purchases()->save(Helper::makeResource('purchases'));
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->expenses()->save(Helper::makeResource('expenses'));
    $resource->references()->save(Helper::makeResource('references'));

    $resource->parent()->associate(Helper::makeResource('kinds'));
    $resource->children()->save(Helper::makeResource('kinds'));

    $resource->save();
});