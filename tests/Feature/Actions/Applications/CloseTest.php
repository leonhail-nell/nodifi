<?php

declare(strict_types=1);

use App\Actions\Applications\Close;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('closes a won application', function () {
    $application = Application::factory()->create();

    $this->app->get(Close::class)->__invoke($application, true);

    expect($application->refresh())
        ->status->toEqual(ApplicationStatus::closedWon())
        ->stage->toEqual(ApplicationStage::won());
});

it('closes a lost application', function () {
    $application = Application::factory()->create();

    $this->app->get(Close::class)->__invoke($application, false);

    expect($application->refresh())
        ->status->toEqual(ApplicationStatus::closedLost())
        ->stage->toEqual(ApplicationStage::closedLost());
});
