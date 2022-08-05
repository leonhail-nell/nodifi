<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_adheres_to_the_correct_response_structure()
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonStructure([
                'data' => [
                    'type',
                    'id',
                    'attributes' => [
                        'guid',
                        'clone',
                        'meta-data',
                        'tnf',
                        'hybrid-tnf',
                        'source-external-reference',
                        'target',
                        'edited',
                        'locked',
                        'status',
                        'stage',
                        'credit-office-name',
                        'settlement-officer-name',
                        'settlement-date',
                        'approval-date',
                        'closed-date',
                        'approval-condition',
                        'settlement-docs-req',
                        'created-at',
                        'updated-at',
                        'archived-at',
                    ],
                    'relationships' => [
                        'addresses' => [
                            'data' => [],
                        ],
                        'assets' => [
                            'data' => [],
                        ],
                        'bid' => [
                            'data',
                        ],
                        'bid-lenders' => [
                            'data' => [],
                        ],
                        'box' => [
                            'data',
                        ],
                        'businesses' => [
                            'data' => [],
                        ],
                        'calculation' => [
                            'data',
                        ],
                        'expenses' => [
                            'data' => [],
                        ],
                        'group' => [
                            'data' => [],
                        ],
                        'incomes' => [
                            'data' => [],
                        ],
                        'leads' => [
                            'data' => [],
                        ],
                        'liabilities' => [
                            'data' => [],
                        ],
                        'loan' => [
                            'data',
                        ],
                        'occupancies' => [
                            'data' => [],
                        ],
                        'people' => [
                            'data' => [],
                        ],
                        'purchases' => [
                            'data' => [],
                        ],
                        'references' => [
                            'data' => [],
                        ],
                        'sub' => [
                            'data',
                        ],
                        'owner' => [
                            'data',
                        ],
                        'users' => [
                            'meta' => [],
                            'links' => [],
                        ],
                        'flow-statuses' => [
                            'data' => [],
                        ],
                        'step-statuses' => [
                            'data' => [],
                        ],
                        'parts' => [
                            'data' => [],
                        ],
                        'validations' => [
                            'meta' => [],
                            'links' => [],
                        ],
                        'quote' => [
                            'data',
                        ],
                        'mapping-results' => [
                            'meta' => [],
                            'links' => [],
                        ],
                        'file-notes' => [
                            'data' => [],
                        ],
                        'commitments' => [
                            'data' => [],
                        ],
                        'event-logs' => [
                            'meta' => [],
                            'links' => [],
                        ],
                        'assister-submissions' => [
                            'data' => [],
                        ],
                        'lender-submissions' => [
                            'data' => [],
                        ],
                    ],
                ],
            ]);
    }
}
