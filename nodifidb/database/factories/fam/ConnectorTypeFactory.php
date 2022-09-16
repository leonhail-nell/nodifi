<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ConnectorType;
use Faker\Generator as Faker;

$factory->define(ConnectorType::class, function (Faker $faker) {
    return [
        'name' => $faker->word(),
        'description' => $faker->sentence(),
        'slug' => $faker->unique()->slug(),
        'lender_submission_flow_slug' => $faker->unique()->slug(),
    ];
});

$factory->state(ConnectorType::class, 'active', fn () => [
    'active' => true,
]);

$factory->state(ConnectorType::class, 'inactive', fn () => [
    'active' => false,
]);
