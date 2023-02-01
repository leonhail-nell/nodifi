<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Faker\Generator as Faker;

$factory->define(LenderSubmission::class, fn (Faker $faker) => [
    'application_id' => factory(Application::class),
    'lender_id' => factory(Lender::class),
    'other_lender_name' => $faker->company(),
    'status' => null,
    'external_reference' => null,
    'external_data' => null,
    'lender_quote_algorithm_slug' => null,
]);

$factory->state(LenderSubmission::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(LenderSubmission::class, 'active', fn () => [
    'active' => 1,
]);

$factory->state(LenderSubmission::class, 'inactive', fn () => [
    'active' => 0,
]);

$factory->state(LenderSubmission::class, 'active-lender-now-finance', fn () => [
    'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
    'active' => 1,
    'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
]);

$factory->state(LenderSubmission::class, 'submission-failed-active-lender-now-finance', fn () => [
    'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
    'active' => 1,
    'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
]);

$factory->state(LenderSubmission::class, 'inactive-lender-now-finance', fn () => [
    'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
    'active' => 0,
]);

$factory->state(LenderSubmission::class, 'active-lender-not-now-finance', fn () => [
    'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-not-now-finance')->id,
    'active' => 1,
]);

$factory->state(LenderSubmission::class, 'active-lender-snow-capital', fn () => [
    'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-snow-capital')->id,
    'active' => 1,
]);

$factory
    ->state(LenderSubmission::class, 'null', fn () => [])
    ->afterMakingState(LenderSubmission::class, 'null', function (LenderSubmission $lenderSubmission) {
        foreach (array_keys($lenderSubmission->getAttributes()) as $attribute) {
            $lenderSubmission->setAttribute($attribute, null);
        }
    });
