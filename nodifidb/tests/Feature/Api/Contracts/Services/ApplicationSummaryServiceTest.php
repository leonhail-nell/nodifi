<?php

namespace Tests\Feature\Api\Contracts\Services;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationSummaryServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_summarise_with_finance_position_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary','target-assister')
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
    public function it_can_summarise_without_finance_position_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity', 'app-summary','target-assister')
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
