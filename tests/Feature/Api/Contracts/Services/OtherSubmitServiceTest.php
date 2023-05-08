<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

class OtherSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_the_other_submit_service_with_reference_using_schema_assertion(): void
    {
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
    }

    /** @test */
    public function it_can_run_the_other_submit_service_without_reference_using_schema_assertion(): void
    {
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
    }
}
