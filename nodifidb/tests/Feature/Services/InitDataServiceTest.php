<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Models\Application\Loan;
use App\Models\Flex\Flow;
use App\Nodifi\Services\InitDataService;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use FlexSeeder;
use FlowSeeder;
use FlowStepStatusSeeder;
use Illuminate\Support\Arr;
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
     * @dataProvider slugDataProvider
     */
    public function it_will_return_the_correct_flow_slug($slugDataProvider)
    {
        Event::fake([TriggeredService::class, InitDataService::class]);

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        /** @var \App\Models\Application\Loan $loan */
        $loan = Loan::where('application_id', $application->id)->first();
        $loan->update(['loan_type' => 'Unsecured']);

        $config = config('nodifi-api-service-init-data');
        $slug = $config['flow_group'][$slugDataProvider][$this->getCurrentTenant()] ?? $config['flow_group'][$slugDataProvider]['default'];

        /** @var \App\Models\Flex\Flow $flow */
        $flow = Flow::where('slug', $slug)->first();
        $flowConfig = $flow->configuration($flow->id);
        $flow->update(['config' => $flowConfig]);

        $returnData = $this
                        ->post(route('run-service', 'init-data'), [
                            'data' => [
                                [
                                    'type' => 'init-flow',
                                    'input' => [
                                        'guid' => $application->guid,
                                        'slug' => $slugDataProvider,
                                    ],
                                ]
                            ]
                        ], $this->authenticateAs($this->resolveActor('admin')))
                        ->assertOk();
        $returnDataSlug = $returnData['data'][0]['output']['flow']['data']['attributes']['slug'];

        $this->assertSame($returnDataSlug, $slug);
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

    private function getCurrentTenant()
    {
        $domain = Arr::first(tenant()->domains);
        return Arr::first(explode('.', $domain));
    }

    public function slugDataProvider(): iterable
    {
        yield 'Now Finance' => ['lender-submission-now-finance'];
        yield 'Society One' => ['lender-submission-society-one'];
        yield 'Plenti' => ['lender-submission-plenti'];
    }
}
