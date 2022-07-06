<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Sub;
use Faker\Generator as Faker;
use Illuminate\Support\Str;
use Tests\Concerns\FactoryHelpers;

$factory->define(Sub::class, function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory
    ->state(Sub::class, 'submitted', function (Faker $faker) {
        return [
            'sf_lead' => Str::random(18),
            'status' => 'Submitted',
        ];
    });

$factory
    ->state(Sub::class, 'settled', function (Faker $faker) {
        return [
            'sf_lead' => Str::random(18),
            'sf_opportunity' => Str::random(18),
            'status' => 'Closed',
            'stage' => 'Won',
        ];
    });

$factory
    ->state(Sub::class, 'lost', function (Faker $faker) {
        return [
            'sf_lead' => Str::random(18),
            'sf_opportunity' => Str::random(18),
            'status' => 'Closed',
            'stage' => 'Lost',
        ];
    });

$factory
    ->state(Sub::class, 'scenario', function (Faker $faker) {
        return [
            'sf_scenario' => 'Some Scenario',
        ];
    });
