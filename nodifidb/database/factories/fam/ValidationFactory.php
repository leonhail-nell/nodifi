<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Validation;
use App\Models\Application\Application;
use App\Models\Application\ValidationRule;
use Faker\Generator as Faker;

$factory->define(Validation::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class)->create()->id,
        'validation_rule_id' => factory(ValidationRule::class)->create()->id,
        'validatable_type' => $faker->word,
        'validatable_id' => $faker->randomDigit,
        'rule' => $faker->sentence(),
        'passed' => $faker->randomElement([0, 1]),
        'message' => $faker->sentence(),
    ];
});