<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Services');

it('can summarise with finance position for a consumer loan app', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->grouped()->consumerJoint()->appSummary()->targetAssister()
        ->create();

    $this
        ->postJson(route('run-service', 'application-summary'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/application-summary-consumer.json');
});

it('can summarise without finance position for a commercial loan app', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->grouped()->commercialEntity()->appSummary()->targetAssister()
        ->create();

    $this
        ->postJson(route('run-service', 'application-summary'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/application-summary-commercial.json');
});
