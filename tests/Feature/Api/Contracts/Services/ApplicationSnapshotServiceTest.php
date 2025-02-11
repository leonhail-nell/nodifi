<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can get the snapshot info with finance position for a consumer loan app', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->grouped()->consumerJoint()->appSummary()
        ->create();

    $this
        ->postJson(route('run-service', 'application-snapshot'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/application-snapshot-consumer.json');
});

it('can get the snapshot info with role tree for a commercial loan app', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->grouped()->commercialEntity()->appSummary()
        ->create();

    $this
        ->postJson(route('run-service', 'application-snapshot'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/application-snapshot-commercial.json');
});

it('can get the snapshot info without role tree and with finance position when', function (?string $kind) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->grouped()->commercialIndividual()->appSummary()
        ->create();

    $application->loan()->update([
        'kind_id' => $kind,
    ]);

    $this
        ->postJson(route('run-service', 'application-snapshot'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/application-snapshot-commercial-individual-sole-trader.json');
})->with('commercialAppTypeProvider');

dataset('commercialAppTypeProvider', function () {
    return [
        'PAYG Chattel Mortgage' => ['2-5'],
        'Sole Trader' => ['2-6'],
    ];
});
