<?php

declare(strict_types=1);

use App\Models\Application\Lead;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    WithFaker::class,
)->group('Services');

it('can run the lead expand service with schema assertion', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/expand.json');
});
