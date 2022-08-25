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

    /** @test */
    public function it_will_return_the_default_flow_slug()
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::where('slug', 'lender-submission-societyone-3')->first();
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $returnData = $this
                        ->post(route('run-service', 'init-data'), [
                            'data' => [
                                [
                                    'type' => 'init-flow',
                                    'input' => [
                                        'guid' => $application->guid,
                                        'slug' => 'lender-submission-society-one',
                                    ],
                                ]
                            ]
                        ], $this->authenticateAs($this->resolveActor('admin')))
                        ->assertOk();
        $returnDataSlug = $returnData['data'][0]['output']['flow']['data']['attributes']['slug'];

        $this->assertSame($returnDataSlug, 'lender-submission-societyone-3');
    }

    /** @test */
    public function it_will_return_the_correct_flow_slug_if_the_loan_type_is_asset()
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::where('slug', 'lender-submission-nowfinance-1')->first();
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $returnData = $this
                        ->post(route('run-service', 'init-data'), [
                            'data' => [
                                [
                                    'type' => 'init-flow',
                                    'input' => [
                                        'guid' => $application->guid,
                                        'slug' => 'lender-submission-now-finance',
                                    ],
                                ]
                            ]
                        ], $this->authenticateAs($this->resolveActor('admin')))
                        ->assertOk();
        $returnDataSlug = $returnData['data'][0]['output']['flow']['data']['attributes']['slug'];

        $this->assertSame($returnDataSlug, 'lender-submission-nowfinance-1');
    }

    /** @test */
    public function it_will_return_the_define_flow_slug_if_does_not_exist_in_the_config()
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::where('slug', 'b2b-consumer-personal-5')->first();
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $returnData = $this
                        ->post(route('run-service', 'init-data'), [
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
                        ->assertOk();
        $returnDataSlug = $returnData['data'][0]['output']['flow']['data']['attributes']['slug'];

        $this->assertSame($returnDataSlug, 'b2b-consumer-personal-5');
    }

    /** @test */
    public function it_will_return_the_correct_flow_slug_if_the_tenant_is_medezi()
    {
        tenant()->clearDomains()->addDomains("medezi.localhost");
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::where('slug', 'lender-submission-plenti-2')->first();
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $returnData = $this
                        ->post(route('run-service', 'init-data'), [
                            'data' => [
                                [
                                    'type' => 'init-flow',
                                    'input' => [
                                        'guid' => $application->guid,
                                        'slug' => 'lender-submission-plenti',
                                    ],
                                ]
                            ]
                        ], $this->authenticateAs($this->resolveActor('admin')))
                        ->assertOk();
        $returnDataSlug = $returnData['data'][0]['output']['flow']['data']['attributes']['slug'];

        $this->assertSame($returnDataSlug, 'lender-submission-plenti-2');
    }
}
