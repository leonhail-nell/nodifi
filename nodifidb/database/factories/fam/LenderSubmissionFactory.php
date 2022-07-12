<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use Faker\Generator as Faker;
use Illuminate\Support\Str;
use Tests\Concerns\FactoryHelpers;

$factory->define(LenderSubmission::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'lender_id' => factory(Lender::class),
        'other_lender_name' => $faker->company,
        'active' =>$faker->randomElement([0,1]),
        'external_reference' => Str::random(20),
        'external_data' => null,
    ];
});

$factory->state(LenderSubmission::class, 'with-application', function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory->state(LenderSubmission::class, 'with-lender', function (Faker $faker) {
    return [
        'lender_id' => FactoryHelpers::factory('lenders'),
    ];
});

$factory
    ->state(LenderSubmission::class, 'null', [])
    ->afterMakingState(LenderSubmission::class, 'null', function (LenderSubmission $lenderSubmission) {
        foreach (array_keys($lenderSubmission->getAttributes()) as $attribute) {
            $lenderSubmission->setAttribute($attribute, null);
        }
    });
