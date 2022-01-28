<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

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
