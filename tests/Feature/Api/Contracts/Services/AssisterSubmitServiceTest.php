<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Illuminate\Support\Facades\Event;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can submit an application to an assister with schema assertion', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()
        ->consumerIndividual()
        ->withFlowStatuses()
        ->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonSchema('schemas/services/assister-submit.json');

    expect($application->refresh())
        ->status->value->toBe('Review')
        ->stage->value->toBe('Submitting to Target');
});

it('correctly set status and stage for scenario', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()
        ->consumerIndividual()
        ->withFlowStatusesInviteFlowTag()
        ->create();
    $application->leads()->save(Lead::factory()->scenario()->create());

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonSchema('schemas/services/assister-submit.json');

    expect($application->refresh())
        ->status->value->toBe('Draft')
        ->stage->value->toBe('Active');
});

it('correctly set status and stage for NodifiCRM', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()
        ->consumerIndividual()
        ->withFlowStatuses()
        ->create();
    $application->leads()->save(Lead::factory()->nodifiCRM()->create());

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonSchema('schemas/services/assister-submit.json');

    expect($application->refresh())
        ->status->value->toBe('Review')
        ->stage->value->toBe('Submitting to Target');
});
