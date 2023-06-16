<?php

namespace Tests\Feature\Services;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Commitment;
use App\Models\Application\Loan;
use App\Models\Application\Term;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\Step;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Config;
use Tests\Concerns\AuthenticatesApiUsers;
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
    public function it_will_return_the_default_flow_slug(string $lenderSlug, string $flowConfigSlug): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_will_return_the_correct_flow_slug_if_the_loan_type_is_asset(string $lenderSlug, string $flowConfigSlug): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
     * @dataProvider medeziFlowProvider
     */
    public function it_will_return_the_correct_flow_slug_if_the_tenant_is_medezi(
        string $lenderSlug,
        string $flowConfigSlug
    ): void {
        $originalDomains = tenant()->domains;

        tenant()->clearDomains()->addDomains('medezi.localhost');

        $this->app->make('url')->forceRootUrl('http://medezi.localhost');

        $application = Application::factory()->consumerIndividual()->create();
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

        tenant()->clearDomains()->addDomains($originalDomains->pluck('domain')->toArray());
    }

    /** @test */
    public function it_will_return_the_correct_config(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_will_return_the_correct_term_group(string $selectedLenderQuoteAlgorithmSlug, string $termGroupSlug, string $loanType): void
    {
        $application = Application::factory()->consumerIndividual()->create();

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
    public function it_will_return_404_status_when_application_is_invalid(): void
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
    public function it_should_create_flow_step_and_status_with_entity_type_in_the_payload(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_should_create_flow_step_and_status_without_entity_type_in_the_payload(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_should_return_the_same_loan_data_with_the_application_loan_data(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_should_return_empty_loan_data_if_there_is_no_loan_data_in_application(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    ): void {
        $this->seed(TermSeeder::class);

        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        /** @var \App\Models\Application\Loan $loan */
        $loan = Loan::firstWhere('application_id', $application->id);
        $loan->update(['selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug]);

        /** @var \App\Models\Application\Term $term */
        $term = Term::firstWhere('slug', $termSlug);

        /** @var \App\Models\Application\Commitment $commitment */
        $commitment = $application->commitments()->save(
            Commitment::factory()->make([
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
    public function it_should_return_a_null_term_group_and_commitment_if_there_is_no_term_group_in_application(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_will_check_if_box_job_run_if_the_application_has_no_box_data(): void
    {
        Bus::fake();

        $application = Application::factory()->consumerIndividual()->create();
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

        Bus::assertDispatched(CreateFoldersForApplication::class);
    }

    /** @test */
    public function it_will_check_if_the_init_data_response_is_same_with_the_application_box_data(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
    public function it_will_return_422_when_flow_slug_is_not_in_config(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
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
            ->assertStatus(422)
            ->assertSee('i-do-not-exist flow is not found in the init data config.');
    }

    /** @test */
    public function it_will_return_422_when_flow_slug_is_in_config_but_the_flow_is_not_seeded(): void
    {
        $application = Application::factory()->consumerIndividual()->create();

        $this->assertEquals('b2b-view-commercial-individual-asset', data_get(config('nodifi-api-service-init-data'), 'flow_group.b2b-view-commercial-individual-asset.default'));

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-view-commercial-individual-asset',
                            'entity-type' => 'people',
                            'entity-id' => 1,
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422)
            ->assertSee('Flow record not found for b2b-view-commercial-individual-asset');
    }

    public function defaultFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-3'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-3'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-3'];
        yield 'Wisr' => ['lender-submission-wisr', 'lender-submission-wisr-1'];
        yield 'Money 3' => ['lender-submission-money-3', 'lender-submission-money-3-1'];
    }

    public function medeziFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-2'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-2'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-2'];
        yield 'Wisr' => ['lender-submission-wisr', 'lender-submission-wisr-1'];
        yield 'Money 3' => ['lender-submission-money-3', 'lender-submission-money-3-1'];
    }

    public function termGroupProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'now-pl-submission-individual', 'Unsecured'];
        yield 'Society One' => ['api-personal-society-one', 'society-pl-submission', 'Unsecured'];
        yield 'Plenti Unsecured' => ['api-personal-plenti', 'plenti-personal-submission', 'Unsecured'];
        yield 'Plenti Secured' => ['nod-asset-plenti', 'plenti-asset-submission', 'Asset Finance'];
        yield 'Wisr Secured' => ['nod-asset-wisr-auto', 'wisr-asset-submission', 'Asset Finance'];
        yield 'Wisr Unsecured' => ['nod-personal-wisr', 'wisr-personal-submission', 'Unsecured'];
    }

    public function termAndTermGroupProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'now-accuracy-001'];
        yield 'Society One' => ['api-personal-society-one', 'society-credit-check-001'];
        yield 'Plenti' => ['api-personal-plenti', 'plenti-privacy-001'];
        yield 'Wisr' => ['nod-personal-wisr', 'wisr-meets-eligibility-001'];
    }

    private function prepFlowConfig($application, $flowConfigSlug = 'test-flow-slug')
    {
        $flow = Flow::factory()->create(['slug' => $flowConfigSlug]);
        $status = $application->flowStatuses()->create();
        $status->flow()->associate($flow)->save();

        $layout = Layout::factory()->create();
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
