<?php

namespace Tests\Feature\Api\Contracts;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationSnapshotServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_get_the_snapshot_info_with_finance_position_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $this
            ->postJson(route('run-service', 'application-snapshot'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/application-snapshot-consumer.json');
    }
    
    /** @test */
    public function it_can_get_the_snapshot_info_with_role_tree_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity', 'app-summary')
            ->create();

        $this
            ->postJson(route('run-service', 'application-snapshot'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/application-snapshot-commercial.json');
    }
    
    /** @test */
    public function the_role_tree_key_have_primary_applicant_people_when_commercial_sole_trader()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-sole-trader', 'app-summary')
            ->create();

        $this
            ->postJson(route('run-service', 'application-snapshot'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/application-snapshot-commercial-sole-trader.json');
    }
}
