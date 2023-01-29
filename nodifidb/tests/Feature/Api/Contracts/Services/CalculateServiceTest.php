<?php

namespace Tests\Feature\Api\Contracts\Services;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class CalculateServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_calculate_service_with_schema_assertion()
    {
        $this->application = FactoryHelpers::factory('applications')->state('commercial-individual', 'with-loan')->create();

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $this->application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/calculate.json');
    }
}
