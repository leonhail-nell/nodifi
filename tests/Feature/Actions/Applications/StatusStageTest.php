<?php

use App\Actions\Applications\StatusStage;
use App\Enums\Applications\ClosedReason;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonImmutable;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('updates a status, stage and settlement date', function () {
    $application = Application::factory()->consumerIndividual()->create();

    StatusStage::make()->__invoke(
        $application,
        ApplicationStatus::closedWon(),
        ApplicationStage::closedWon(),
        new CarbonImmutable('06-06-2025'),
        null,
        null,
        null,
        null,
    );

    $application->refresh();

    expect($application->status)->toEqual(ApplicationStatus::closedWon());
    expect($application->stage)->toEqual(ApplicationStage::closedWon());
    expect($application->settlement_date)->toEqual(new CarbonImmutable('06-06-2025'));
    expect($application->submitted_to_lender_date)->toBeNull();
    expect($application->approval_date)->toBeNull();
    expect($application->closed_reason)->toBeNull();
});

it('updates submitted and approved dates', function () {
    $application = Application::factory()->consumerIndividual()->create();

    StatusStage::make()->__invoke(
        $application,
        ApplicationStatus::submitted(),
        ApplicationStage::submittedToLender(),
        null,
        new CarbonImmutable('01-06-2025'),
        new CarbonImmutable('05-06-2025'),
        null,
        null,
    );

    $application->refresh();

    expect($application->status)->toEqual(ApplicationStatus::submitted());
    expect($application->stage)->toEqual(ApplicationStage::submittedToLender());
    expect($application->settlement_date)->toBeNull();
    expect($application->submitted_to_lender_date)->toEqual(new CarbonImmutable('01-06-2025'));
    expect($application->approval_date)->toEqual(new CarbonImmutable('05-06-2025'));
    expect($application->closed_reason)->toBeNull();
});

it('updates closed reason when status is closed lost', function () {
    $application = Application::factory()->consumerIndividual()->create();

    StatusStage::make()->__invoke(
        $application,
        ApplicationStatus::closedLost(),
        ApplicationStage::closedLost(),
        null,
        null,
        null,
        new CarbonImmutable('05-06-2025'),
        ClosedReason::NoResponseFromClient,
    );

    $application->refresh();

    expect($application->status)->toEqual(ApplicationStatus::closedLost());
    expect($application->stage)->toEqual(ApplicationStage::closedLost());
    expect($application->closed_date)->toEqual(new CarbonImmutable('05-06-2025'));
    expect($application->closed_reason)->toEqual(ClosedReason::NoResponseFromClient);
});
