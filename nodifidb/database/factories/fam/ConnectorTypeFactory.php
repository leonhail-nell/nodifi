<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ConnectorType;
use Faker\Generator as Faker;

$factory->define(ConnectorType::class, function (Faker $faker) {
    return [
        'slug' => $faker->unique()->slug(),
        'lender_quote_algorithm_slug' => $faker->unique()->slug(),
        'name' => $faker->word(),
        'description' => $faker->sentence(),
    ];
});

$factory->state(ConnectorType::class, 'active', fn () => [
    'active' => true,
]);

$factory->state(ConnectorType::class, 'inactive', fn () => [
    'active' => false,
]);
