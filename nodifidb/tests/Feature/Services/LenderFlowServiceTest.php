<?php

namespace Tests\Feature\Services;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LenderFlowServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_resolves_the_application_lender_flow_when_credentials_exist()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        tap($application->owner->ownedConnectors()->create([
            'active' => true,
            'settings' => ['token-key' => 'the user token key'],
        ]), function (Connector $connector) {
            $connector->type()->associate(
                ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE)
            )->save();
        });

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertOk()
            ->assertJsonFragment([
                'flow' => 'lender-submission-now-finance-3',
            ]);
    }
}
