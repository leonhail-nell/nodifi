<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\Step;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Storage::fake();
    Passport::actingAs($this->resolveActor('admin'));
});

it('can get init data service details', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfigForContractTest($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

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
});

function prepFlowConfigForContractTest($application, $flowConfigSlug = 'test-flow-slug')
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
