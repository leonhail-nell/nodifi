<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use Faker\Generator as Faker;

$factory->define(AssisterSubmission::class, fn (Faker $faker) => [
    'application_id' => factory(Application::class),
    'active' => $faker->randomElement([0, 1]),
    'external_reference' => $faker->uuid(),
    'assister_id' => factory(Assister::class),
]);

$factory->state(AssisterSubmission::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(AssisterSubmission::class, 'active', fn () => [
    'active' => 1,
]);

$factory->state(AssisterSubmission::class, 'set-sf-opportunity-id', fn () => [
    'external_data' => [
        'sf-opportunity' => 'alreadyset',
    ],
]);

$factory->state(AssisterSubmission::class, 'inactive', fn () => [
    'active' => 0,
]);

$factory
    ->state(AssisterSubmission::class, 'null', fn () => [])
    ->afterMakingState(AssisterSubmission::class, 'null', function (AssisterSubmission $assisterSubmission) {
        foreach (array_keys($assisterSubmission->getAttributes()) as $attribute) {
            $assisterSubmission->setAttribute($attribute, null);
        }
    });
