<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can run calculate service with schema assertion', function () {
    $application = Application::factory()->commercialIndividual()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'calculate'), [
            'data' => [
                'application-id' => $application->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/calculate.json');
});
