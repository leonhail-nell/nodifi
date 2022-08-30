<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Models\Flex\Flow;
use App\Nodifi\Services\InitDataService;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use FlexSeeder;
use FlowSeeder;
use FlowStepStatusSeeder;
use Tests\TenantedTestCase;

class InitDataServiceTest extends TenantedTestCase
{
    use MocksGuzzle;
    use AuthenticatesApiUsers;

    /** @var class-string[] */
    protected array $seeders = [
        FlexSeeder::class,
        FlowSeeder::class,
        FlowStepStatusSeeder::class,
    ];

    /**
     * @test
     * @dataProvider defaultFlowProvider
     */
    public function it_will_return_the_default_flow_slug(string $lenderSlug, string $flowConfigSlug)
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::firstWhere('slug', $flowConfigSlug);
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $this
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
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonFragment([
                'slug' => $flowConfigSlug,
            ]);
    }

    /**
     * @test
     * @dataProvider defaultFlowProvider
     */
    public function it_will_return_the_correct_flow_slug_if_the_loan_type_is_asset(string $lenderSlug, string $flowConfigSlug)
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::firstWhere('slug', $flowConfigSlug);
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $lenderSlug,
                        ],
                    ]
                ]
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonFragment([
                'slug' => $flowConfigSlug,
            ]);
    }

    /** @test */
    public function it_will_return_the_define_flow_slug_if_does_not_exist_in_the_config()
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::firstWhere('slug', 'b2b-consumer-personal-5');
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => 'b2b-consumer-personal-5',
                        ],
                    ]
                ]
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonFragment([
                'slug' => 'b2b-consumer-personal-5',
            ]);
    }

    /**
     * @test
     * @dataProvider medeziFlowProvider
     */
    public function it_will_return_the_correct_flow_slug_if_the_tenant_is_medezi(
        string $lenderSlug,
        string $flowConfigSlug
    ) {
        $originalDomains = tenant()->domains;

        tenant()->clearDomains()->addDomains('medezi.localhost');

        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::firstWhere('slug', $flowConfigSlug);
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $this
            ->postJson(route('run-service', 'init-data'), [
                'data' => [
                    [
                        'type' => 'init-flow',
                        'input' => [
                            'guid' => $application->guid,
                            'slug' => $lenderSlug,
                        ],
                    ]
                ]
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonFragment([
                'slug' => $flowConfigSlug,
            ]);
        
        tenant()->clearDomains()->addDomains($originalDomains);
    }

    public function defaultFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-nowfinance-3'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-3'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-societyone-3'];
    }

    public function medeziFlowProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-nowfinance-2'];
        yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-2'];
        yield 'Society One' => ['lender-submission-society-one', 'lender-submission-societyone-2'];
    }
}
