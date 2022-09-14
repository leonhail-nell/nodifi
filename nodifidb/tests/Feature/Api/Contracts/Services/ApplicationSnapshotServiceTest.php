<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Nodifi\Enum\Kinds\Loan as LoanEnum;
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

    /** @test
     *  @dataProvider commercialAppTypeProvider
     */
    public function it_can_get_the_snapshot_info_without_role_tree_and_with_finance_position_when(?string $kind)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states(
                'grouped', 
                'commercial-individual', 
                'app-summary')
            ->create();

        $application->loan()->update([
            'kind_id' => $kind
        ]);

        $a = $this
            ->postJson(route('run-service', 'application-snapshot'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/application-snapshot-commercial-individual-sole-trader.json');
            
    }

    public function commercialAppTypeProvider()
    {
        return [
            'PAYG Chattel Mortgage' => ['2-5'],
            'Sole Trader' => ['2-6'],
        ];
    }
}
