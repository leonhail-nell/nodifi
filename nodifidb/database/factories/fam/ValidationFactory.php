<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Validation;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Faker\Generator as Faker;

$factory->define(Validation::class, function (Faker $faker) {
    return [
        'rule_name' => $faker->word(),
        'rule_resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'rule_level' => $faker->randomElement(['record', 'field']),
        'status' => ValidationEngine::status200(),
        'passed' => $faker->randomElement([0, 1]),
        'message' => $faker->sentence(),
    ];
});

$factory->afterCreating(Validation::class, function ($resource)
{
    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->field()->associate(Helper::getRandomRecords('fields'));
    $resource->validationRule()->associate(Helper::makeResource('validation-rules'));

    // validatable resource - overwrite default values
    $validatableResources = ValidationEngine::getValidatableResources();
    $validatableResource = CommonHelpers::randomize($validatableResources, 1);
    $validatableResource = array_pop($validatableResource);

    $resource->validatable()->associate(Helper::makeResource($validatableResource));

    $resource->save();
});