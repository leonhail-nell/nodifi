<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Field;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Faker\Generator as Faker;

$factory->define(Field::class, function (Faker $faker) {
    return [
        'id'          => $faker->unique()->word . '-' . strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active'      => 1,
        'resource'    => $faker->name,
        'name'        => $faker->name,
        'label'       => $faker->name,
    ];
});

$factory->afterCreating(Field::class, function ($resource) {

    // hasMany
    $validation = Helper::makeResource('validations');

    $validatableResources = ValidationEngine::getValidatableResources();
    $validatableResource = CommonHelpers::randomize($validatableResources, 1);
    $validatableResource = array_pop($validatableResource);

    $validation->validatable()->associate(Helper::makeResource($validatableResource));
    $validation->save();

    $resource->validations()->save($validation);
    $resource->validationRules()->save(Helper::getRandomRecords('validation-rules'));
    $resource->flows()->save(Helper::makeResource('flows'));

    $resource->save();
});
