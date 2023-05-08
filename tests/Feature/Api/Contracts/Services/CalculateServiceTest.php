<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

class CalculateServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_calculate_service_with_schema_assertion(): void
    {
        $application = Application::factory()->commercialIndividual()->withLoan()->create();

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/calculate.json');
    }
}
