<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Flex\StepStatus;
use Faker\Generator as Faker;

$factory->define(StepStatus::class, fn (Faker $faker) => [
    'value' => $faker->randomElement(['valid', 'dirty', 'pristine']),
]);
