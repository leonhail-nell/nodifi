<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(AssisterSubmission::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'active' => $faker->randomElement([0, 1]),
        'external_reference' => $faker->uuid(),
        'assister_id' => factory(Assister::class),
    ];
});

$factory->state(AssisterSubmission::class, 'with-application', function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory->state(AssisterSubmission::class, 'active', function (Faker $faker) {
    return [
        'active' => 1,
    ];
});

$factory->state(AssisterSubmission::class, 'set-sf-opportunity-id', function (Faker $faker) {
    return [
        'external_data' => [
            'sf-opportunity' => 'alreadyset',
        ],
    ];
});

$factory->state(AssisterSubmission::class, 'inactive', function (Faker $faker) {
    return [
        'active' => 0,
    ];
});

$factory
    ->state(AssisterSubmission::class, 'null', [])
    ->afterMakingState(AssisterSubmission::class, 'null', function (AssisterSubmission $assisterSubmission) {
        foreach (array_keys($assisterSubmission->getAttributes()) as $attribute) {
            $assisterSubmission->setAttribute($attribute, null);
        }
    });
