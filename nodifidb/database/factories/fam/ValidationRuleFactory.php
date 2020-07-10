<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ValidationRule;
use Faker\Generator as Faker;

$factory->define(ValidationRule::class, function (Faker $faker) {
    return [
        'resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'name' => $faker->name,
        'validator' => $faker->sentence(),
        'data' => json_encode([
            'name' => 'rule'
        ])
    ];
});