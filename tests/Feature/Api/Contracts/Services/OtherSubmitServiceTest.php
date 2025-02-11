<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can run the other submit service with reference using schema assertion', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'My Other Lender',
                'reference' => 'A-1099053',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/other-submit.json');
});

it('can run the other submit service without reference using schema assertion', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'My Other Lender',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/other-submit.json');
});
