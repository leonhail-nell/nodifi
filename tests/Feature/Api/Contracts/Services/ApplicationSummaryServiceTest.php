<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class ApplicationSummaryServiceTest extends TenantedTestCase
{
    use MocksSnowflakes;

    /** @test */
    public function it_can_summarise_with_finance_position_for_a_consumer_loan_app(): void
    {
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
    }

    /** @test */
    public function it_can_summarise_without_finance_position_for_a_commercial_loan_app(): void
    {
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
    }
}
