<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Validation;
use App\Models\Application\Application;
use App\Models\Application\ValidationRule;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Faker\Generator as Faker;

$factory->define(Validation::class, function (Faker $faker) {
    return [
        // 'application_id' => Helper::makeResource('applications')->id, // cannot be null
        // 'validation_rule_id' => Helper::makeResource('validation-rules')->id, // cannot be null
        'rule_name' => $faker->word(),
        'rule_resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'rule_level' => $faker->randomElement(['record', 'field']),
        'passed' => $faker->randomElement([0, 1]),
        'message' => $faker->sentence(),
    ];
});

$factory->afterCreating(Validation::class, function ($resource)
{
    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->field()->associate(Helper::makeResource('fields'));
    $resource->validationRule()->associate(Helper::makeResource('validation-rules'));

    // validatable resource - overwrite default values
    $validatableResources = ValidationEngine::getValidatableResources();
    $validatableResource = CommonHelpers::randomize($validatableResources, 1);
    $validatableResource = array_pop($validatableResource);

    $resource->validatable()->associate(Helper::makeResource($validatableResource));

    $resource->save();
});