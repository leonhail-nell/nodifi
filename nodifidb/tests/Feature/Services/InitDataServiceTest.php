<?php

namespace Tests\Feature\Services;

use App\Jobs\CreateBox;
use App\Models\Application\Commitment;
use App\Models\Application\Loan;
use App\Models\Application\Term;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Config;
use TermSeeder;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group Slow
 */
class InitDataServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /**
     * @test
     *
     * @dataProvider defaultFlowProvider
     */
    public function it_will_return_the_default_flow_slug(string $lenderSlug, string $flowConfigSlug)
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, $flowConfigSlug);

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $lenderSlug,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertSame($flowConfigSlug, $response->json('data.0.output.flow.data.attributes.slug'));
    }

    /**
     * @test
     *
     * @dataProvider defaultFlowProvider
     */
    public function it_will_return_the_correct_flow_slug_if_the_loan_type_is_asset(string $lenderSlug, string $flowConfigSlug)
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, $flowConfigSlug);

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $lenderSlug,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertSame($flowConfigSlug, $response->json('data.0.output.flow.data.attributes.slug'));
    }

    /** @test */
    public function it_identifies_invalid_flow_slug()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application);

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);
    }

    /**
     * @test
     *
     * @dataProvider medeziFlowProvider
     */
    public function it_will_return_the_correct_flow_slug_if_the_tenant_is_medezi(
        string $lenderSlug,
        string $flowConfigSlug
    ) {
        $originalDomains = tenant()->domains;

        tenant()->clearDomains()->addDomains('medezi.localhost');

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, $flowConfigSlug);

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $lenderSlug,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertSame($flowConfigSlug, $response->json('data.0.output.flow.data.attributes.slug'));

        tenant()->clearDomains()->addDomains($originalDomains);
    }

    /** @test */
    public function it_will_return_the_correct_config()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $flow = $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertEqualsCanonicalizing(data_get($flow, 'config'), $response->json('data.0.output.flow.data.attributes.config'));
    }

    /**
     * @test
     *
     * @dataProvider termGroupProvider
     */
    public function it_will_return_the_correct_term_group(string $selectedLenderQuoteAlgorithmSlug, string $termGroupSlug, string $loanType)
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Application\Loan $loan */
        $loan = Loan::firstWhere('application_id', $application->id);
        $loan->update([
            'selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug,
            'loan_type' => $loanType,
        ]);
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertSame($termGroupSlug, $response->json('data.0.output.term-group'));
    }

    /** @test */
    public function it_will_return_404_status_when_application_is_invalid()
    {
        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => 'i-do-not-exist',
                            'slug' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(404);
    }

    /** @test */
    public function it_should_create_flow_step_and_status_with_entity_type_in_the_payload()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertNotNull($response->json('data.0.output.application.included.2'));
        $this->assertNotNull($response->json('data.0.output.application.included.4'));
    }

    /** @test */
    public function it_should_create_flow_step_and_status_without_entity_type_in_the_payload()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertNotNull($response->json('data.0.output.application.included.2'));
        $this->assertNotNull($response->json('data.0.output.application.included.4'));
    }

    /** @test */
    public function it_should_return_the_same_loan_data_with_the_application_loan_data()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertEqualsCanonicalizing([
            'type' => 'loans',
            'id' => (string) $application->loan->id,
        ], $response->json('data.0.output.application.data.relationships.loan.data'));
    }

    /** @test */
    public function it_should_return_empty_loan_data_if_there_is_no_loan_data_in_application()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $application->loan()->delete();

        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertArrayHasKey('data', $response->json('data.0.output.application.data.relationships.loan'));
        $this->assertEmpty($response->json('data.0.output.application.data.relationships.loan.data'));
    }

    /**
     * @test
     *
     * @dataProvider termAndTermGroupProvider
     */
    public function it_will_check_the_commitment_records_should_not_be_null_if_it_has_a_term_group(
        string $selectedLenderQuoteAlgorithmSlug,
        string $termSlug
    ) {
        $this->seed(TermSeeder::class);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        /** @var \App\Models\Application\Loan $loan */
        $loan = Loan::firstWhere('application_id', $application->id);
        $loan->update(['selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug]);

        /** @var \App\Models\Application\Term $term */
        $term = Term::firstWhere('slug', $termSlug);

        /** @var \App\Models\Application\Commitment $commitment */
        $commitment = $application->commitments()->save(
            factory(Commitment::class)->make([
                'committer_user_id' => $application->owner_user_id,
                'application_id' => $application->id,
            ])
        );

        $commitment->terms()->sync([$term->getKey()]);

        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $data = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertNotNull(data_get($data, 'data.0.output.commitment'));
    }

    /** @test */
    public function it_should_return_a_null_term_group_and_commitment_if_there_is_no_term_group_in_application()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertArrayHasKey('term-group', $response->json('data.0.output'));
        $this->assertArrayHasKey('commitment', $response->json('data.0.output'));

        $this->assertNull($response->json('data.0.output.term-group'));
        $this->assertNull($response->json('data.0.output.commitment'));
    }

    /** @test */
    public function it_will_check_if_box_job_run_if_the_application_has_no_box_data()
    {
        Bus::fake();

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $application->box()->delete();

        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        Config::set(['services.box.enabled' => true]);

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEqualsCanonicalizing([
            'folder-status' => 'new',
            'data' => [],
        ], $response->json('data.0.output.application.data.relationships.box'));

        Bus::assertDispatched(CreateBox::class);
    }

    /** @test */
    public function it_will_check_if_the_init_data_response_is_same_with_the_application_box_data()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $box = $application->box;

        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $response = $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal',
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals($box->id, $response->json('data.0.output.application.data.relationships.box.data.id'));
    }

    /** @test */
    public function it_will_return_422_when_flow_slug_is_in_config_but_the_flow_is_not_seeded()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $flow = config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default');

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $flow,
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422)
            ->assertSee('flow is not found in the init data config.');
    }

    /** @test */
    public function it_will_return_422_when_flow_slug_is_not_found_in_config()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        $this
             ->postJson(route('run-service', 'init-data'), [
                 'data' => [
                     [
                         'type' => 'init-flow',
                         'input' => [
                             'guid' => $application->guid,
                             'slug' => 'consumer-asset-flow',
                             'entity-type' => 'people',
                             'entity-id' => 1,
                         ],
                     ],
                 ],
             ], $this->authenticateAs($this->resolveActor('admin')))
             ->assertStatus(422)
             ->assertSee('flow is not found in the init data config.');
    }

    public function defaultFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-3'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-3'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-3'];
    }

    public function medeziFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-2'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-2'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-2'];
    }

    public function termGroupProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'now-pl-submission-individual', 'Unsecured'];
        yield 'Society One' => ['api-personal-society-one', 'society-pl-submission', 'Unsecured'];
        yield 'Plenti Unsecured' => ['api-personal-plenti', 'plenti-personal-submission', 'Unsecured'];
        yield 'Plenti Secured' => ['nod-asset-plenti', 'plenti-asset-submission', 'Asset Finance'];
    }

    public function termAndTermGroupProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'now-accuracy-001'];
        yield 'Society One' => ['api-personal-society-one', 'society-credit-check-001'];
        yield 'Plenti' => ['api-personal-plenti', 'plenti-privacy-001'];
    }

    private function prepFlowConfig($application, $flowConfigSlug = 'test-flow-slug')
    {
        $flow = FactoryHelpers::factory('flows')->create(['slug' => $flowConfigSlug]);
        $status = $application->flowStatuses()->create();
        $status->flow()->associate($flow)->save();

        $layout = FactoryHelpers::factory('layouts')->create();
        collect(['First', 'Second', 'Third', 'Fourth', 'Fifth'])
             ->map(fn ($name, $key): Step => Step::make([
                 'name' => $name,
                 'index' => $key + 1,
             ]))
             ->each(function (Step $step) use ($layout, $flow) {
                 $step->flow()->associate($flow);
                 $step->layout()->associate($layout);
                 $step->save();
             });
        $flow->update([
            'config' => Flow::configuration($flow->id),
        ]);

        return $flow;
    }
}
