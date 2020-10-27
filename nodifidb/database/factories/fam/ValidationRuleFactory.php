<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\ValidationRule;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Faker\Generator as Faker;

$factory->define(ValidationRule::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->word . '-' . strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active' => 1,
        'resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'strict' => $faker->randomElement([0, 1]),
        'level' => $faker->randomElement(['record', 'field']),
        'name' => $faker->name,
        'value' => $faker->sentence(),
        'validator' => $faker->sentence(),
        'data' => json_encode([
            'name' => 'rule'
        ])
    ];
});

$factory->afterCreating(ValidationRule::class, function ($resource) {

    // hasMany
    $validation = Helper::makeResource('validations');

    $validatableResources = ValidationEngine::getValidatableResources();
    $validatableResource = CommonHelpers::randomize($validatableResources, 1);
    $validatableResource = array_pop($validatableResource);

    $validation->validatable()->associate(Helper::makeResource($validatableResource));
    $validation->save();

    $resource->validations()->save($validation);

    // belongsTo
    $resource->field()->associate(Helper::getRandomRecords('fields'));

    // belongsToMany
    $resource->flows()->save(Helper::makeResource('flows'));

    $resource->save();
});
