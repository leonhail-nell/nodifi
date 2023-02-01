<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ConnectorType;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(ConnectorType::class, fn (Faker $faker) => [
    'name' => $faker->word(),
    'description' => $faker->sentence(),
    'slug' => Str::slug($faker->sentence()),
    'lender_submission_flow_slug' => Str::slug($faker->sentence()),
]);

$factory->state(ConnectorType::class, 'active', fn () => [
    'active' => true,
]);

$factory->state(ConnectorType::class, 'inactive', fn () => [
    'active' => false,
]);
