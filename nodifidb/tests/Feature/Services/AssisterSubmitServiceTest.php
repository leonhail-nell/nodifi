<?php

namespace Tests\Feature\Services;

use App\Jobs\Salesforce\FlowCompleted;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use Illuminate\Support\Facades\Bus;

/**
 * @group Services
 */
class AssisterSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_submit_assister_to_an_application()
    {
        $application = FactoryHelpers::factory('applications')->create(['target' => 'Assister']);

        Bus::fake(FlowCompleted::class);

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 1
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        // dd($test->getContent());

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            // dd($job->application->id, $application->id);
            return $job->application->id === $application->id;
        });
    }

  
}
