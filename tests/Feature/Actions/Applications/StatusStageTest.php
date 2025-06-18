<?php

use App\Actions\Applications\StatusStage;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonImmutable;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('updates a status, stage and date', function () {
    $application = Application::factory()->consumerIndividual()->create();

    StatusStage::make()->__invoke($application, ApplicationStatus::closedWon(), ApplicationStage::closedWon(), new CarbonImmutable('06-06-2025'));

    $application->refresh();

    expect($application->status)->toEqual(ApplicationStatus::closedWon());
    expect($application->stage)->toEqual(ApplicationStage::closedWon());
    expect($application->settlement_date)->toEqual(new CarbonImmutable('06-06-2025'));
});

it('updates a status and stage controller', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $this->post(route('inertia.applications.statusstage', $application), [
        'status' => ApplicationStatus::closedWon(),
        'stage' => ApplicationStage::closedWon(),
        'settlement_date' => new CarbonImmutable('06-06-2025'),
    ])->assertRedirect();

    $application->refresh();

    expect($application->status)->toEqual(ApplicationStatus::closedWon());
    expect($application->stage)->toEqual(ApplicationStage::closedWon());
    expect($application->settlement_date)->toEqual(new CarbonImmutable('06-06-2025'));
});

it('fails validation if status or stage not present', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $this->post(route('inertia.applications.statusstage', $application), [
    ])->assertSessionHasErrors(['status', 'stage']);
});
