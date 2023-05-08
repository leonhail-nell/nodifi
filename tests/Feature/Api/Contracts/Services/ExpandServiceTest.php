<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Lead;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class ExpandServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use WithFaker;

    /** @test */
    public function it_can_run_the_lead_expand_service_with_schema_assertion(): void
    {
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
    }
}
