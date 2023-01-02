<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(LenderSubmission::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'lender_id' => factory(Lender::class),
        'other_lender_name' => $faker->company(),
        'status' => null,
        'external_reference' => null,
        'external_data' => null,
        'lender_quote_algorithm_slug' => null,
    ];
});

$factory->state(LenderSubmission::class, 'with-application', function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory->state(LenderSubmission::class, 'active', function (Faker $faker) {
    return [
        'active' => 1,
    ];
});

$factory->state(LenderSubmission::class, 'inactive', function (Faker $faker) {
    return [
        'active' => 0,
    ];
});

$factory->state(LenderSubmission::class, 'active-lender-now-finance', function (Faker $faker) {
    return [
        'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
        'active' => 1,
        'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
    ];
});

$factory->state(LenderSubmission::class, 'submission-failed-active-lender-now-finance', function (Faker $faker) {
    return [
        'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
        'active' => 1,
        'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
    ];
});

$factory->state(LenderSubmission::class, 'inactive-lender-now-finance', function (Faker $faker) {
    return [
        'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
        'active' => 0,
    ];
});

$factory->state(LenderSubmission::class, 'active-lender-not-now-finance', function (Faker $faker) {
    return [
        'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-not-now-finance')->id,
        'active' => 1,
    ];
});

$factory->state(LenderSubmission::class, 'active-lender-snow-capital', function (Faker $faker) {
    return [
        'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-snow-capital')->id,
        'active' => 1,
    ];
});

$factory
    ->state(LenderSubmission::class, 'null', [])
    ->afterMakingState(LenderSubmission::class, 'null', function (LenderSubmission $lenderSubmission) {
        foreach (array_keys($lenderSubmission->getAttributes()) as $attribute) {
            $lenderSubmission->setAttribute($attribute, null);
        }
    });
