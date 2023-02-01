<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Sub;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Sub::class, fn (Faker $faker) => [
    'application_id' => factory(Application::class),
]);

$factory
    ->state(Sub::class, 'submitted', fn () => [
        'sf_lead' => Str::random(18),
        'status' => 'Submitted',
    ]);

$factory
    ->state(Sub::class, 'settled', fn () => [
        'sf_lead' => Str::random(18),
        'sf_opportunity' => Str::random(18),
        'status' => 'Closed',
        'stage' => 'Won',
    ]);

$factory
    ->state(Sub::class, 'lost', fn () => [
        'sf_lead' => Str::random(18),
        'sf_opportunity' => Str::random(18),
        'status' => 'Closed',
        'stage' => 'Lost',
    ]);

$factory
    ->state(Sub::class, 'scenario', fn () => [
        'sf_scenario' => 'Some Scenario',
    ]);
