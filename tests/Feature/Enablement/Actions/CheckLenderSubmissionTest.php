<?php

declare(strict_types=1);

use App\Enablement\Actions\CheckLenderSubmission;
use App\Enablement\Exceptions\LenderSubmissionValidationException;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Commercial\PepperSeeder as PepperCommercialSeeder;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder as PepperConsumerSeeder;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
);

beforeEach(function () {
    $this->travelTo('2025-04-17');

    $this->seed(PepperConsumerSeeder::class);
    $this->seed(PepperCommercialSeeder::class);
});

it('calls action successfully if it has no errors', function () {
    $application = Application::firstWhere('guid', PepperConsumerSeeder::APPLICATION_SECURED_PEPPER);

    expect(fn () => app(CheckLenderSubmission::class)($application))
        ->not->toThrow(LenderSubmissionValidationException::class);
});

it('gets submission error when the application is not yet ready for submission', function () {
    $application = Application::firstWhere('guid', PepperConsumerSeeder::APPLICATION_SECURED_PEPPER);

    $application->loan->update([
        'sale_type' => null,
    ]);

    expect(fn () => app(CheckLenderSubmission::class)($application))
        ->toThrow(LenderSubmissionValidationException::class)
        ->and(fn ($e) => expect($e->errors())->toMatchArray([
            'message' => 'Application unable to be submitted, please submit a bug report and contact your broker success manager for assistance.',
        ]));
});

it('can merge all submission errors in an application', function () {
    $application = Application::firstWhere('guid', PepperConsumerSeeder::APPLICATION_SECURED_PEPPER);

    $application->loan->update([
        'sale_type' => null,
    ]);

    $application->owner->ownedConnectors()->delete();

    expect(fn () => app(CheckLenderSubmission::class)($application))
        ->toThrow(LenderSubmissionValidationException::class)
        ->and(fn ($e) => expect($e->errors())->toMatchArray([
            'message' => 'Application unable to be submitted, please submit a bug report and contact your broker success manager for assistance.',
        ]));
});
