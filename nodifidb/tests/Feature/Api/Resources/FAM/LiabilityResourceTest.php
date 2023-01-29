<?php

namespace Tests\Feature\Api\Resources\FAM;

use Carbon\Carbon;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LiabilityResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_a_liability_resource()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('liabilities')
            ->doCreate([
                'type' => 'liabilities',
                'attributes' => [
                    'amount-financed' => 1728760.92,
                    'amount-owing' => 53464.13,
                    'credit-limit' => 194089.78,
                    'description-other' => 'Eos amet consequatur et vero libero qui.',
                    'end-date' => '2014-04-10',
                    'financial-institution' => 'AMP',
                    'interest-rate' => 247539773.34,
                    'liability-description' => 'Laborum votibus necessitatibus.',
                    'loan-account-number' => '45025204',
                    'mortgage-structure' => 'Total Term',
                    'other-institution' => 'Lilly Torphy',
                    'to-be-paid-out' => 'Yes',
                    'lender-wisr-close-account' => 0,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonSchema('schemas/liability.show.json');
    }

    /** @test */
    public function it_can_update_liability_resource()
    {
        Carbon::setTestNow('2022-11-24 00:00:00');

        /** @var \App\Models\Application\Liability */
        $liability = FactoryHelpers::factory('liabilities')->create();

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('liabilities')
            ->doUpdate([
                'type' => 'liabilities',
                'id' => (string) $liability->getKey(),
                'attributes' => [
                    'amount-financed' => 1728760.92,
                    'amount-owing' => 53464.13,
                    'credit-limit' => 194089.78,
                    'description-other' => 'Eos amet consequatur et vero libero qui.',
                    'end-date' => '2014-04-10',
                    'financial-institution' => 'AMP',
                    'interest-rate' => 247539773.34,
                    'liability-description' => 'Laborum votibus necessitatibus.',
                    'loan-account-number' => '45025204',
                    'mortgage-structure' => 'Total Term',
                    'other-institution' => 'Lilly Torphy',
                    'to-be-paid-out' => 'Yes',
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/liability.show.json');
    }

    /** @test */
    public function it_can_delete_any_liability()
    {
        /** @var \App\Models\Application\Liability */
        $liability = FactoryHelpers::factory('liabilities')->create();

        $this
            ->withResourceType('liabilities')
            ->doDelete($liability->getKey())
            ->assertStatus(204);
    }
}
