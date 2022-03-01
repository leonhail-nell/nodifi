<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\StepStatus;
use Faker\Generator as Faker;

$factory->define(StepStatus::class, function (Faker $faker) {
    return [
        'value' => $faker->randomElement(['valid', 'dirty', 'pristine']),
    ];
});
