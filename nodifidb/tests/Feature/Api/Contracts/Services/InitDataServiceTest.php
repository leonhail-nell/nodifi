<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class InitDataServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_get_init_data_service_details()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $this->prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

        $this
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
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/init-data.json');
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
