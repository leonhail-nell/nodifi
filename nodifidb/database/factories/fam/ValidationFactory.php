<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Validation;
use App\Models\Application\Application;
use App\Models\Application\ValidationRule;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Validation::class, function (Faker $faker) {
    return [
        // 'application_id' => Helper::makeResource('applications')->id, // cannot be null
        // 'validation_rule_id' => Helper::makeResource('validation-rules')->id, // cannot be null
        'validatable_type' => $faker->word,
        'validatable_id' => $faker->randomDigit,
        'rule_name' => $faker->sentence(),
        'rule_resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'rule_level' => $faker->randomElement(['record', 'field']),
        'passed' => $faker->randomElement([0, 1]),
        'message' => $faker->sentence(),
    ];
});

$factory->afterCreating(Validation::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->validationRule()->associate(Helper::makeResource('validation-rules'));

    $resource->save();
});