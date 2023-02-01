<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Commitment;
use App\Models\Application\Term;
use Faker\Generator as Faker;

$factory->define(Commitment::class, fn (Faker $faker) => [
    'application_id' => factory(Application::class),
]);

$factory
    ->state(Commitment::class, 'with-terms', fn () => [])
    ->afterCreatingState(Commitment::class, 'with-terms', function (Commitment $commitment) {
        $commitment->terms()->save(
            factory(Term::class)->make()
        );
    });
