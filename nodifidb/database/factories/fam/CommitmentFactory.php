<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Commitment;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Commitment::class, function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory
    ->state(Commitment::class, 'with-terms', fn () => [])
    ->afterCreatingState(Commitment::class, 'with-terms', function (Commitment $commitment) {
        $commitment->terms()->save(
            FactoryHelpers::factory('terms')->make()
        );
    });
