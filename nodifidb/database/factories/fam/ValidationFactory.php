<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Validation;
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

$factory->afterCreating(Validation::class, function ($resource) {
    // belongsTo
    $validatableResource = CommonHelpers::randomize(['loans', 'people', 'businesses', 'references'], 1);
    $validatableResource = array_pop($validatableResource);

    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->field()->associate(Helper::getRandomRecords('fields'));
    $resource->validationRule()->associate(Helper::getRandomRecords('validation-rules', [
        'resource' => $validatableResource,
    ]));

    $resource->validatable()->associate(Helper::makeResource($validatableResource));

    $resource->save();
});
