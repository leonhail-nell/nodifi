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
                'assister' => "nodifi-referral-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        // dd($test->getContent());

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->id === $application->id;
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_slug()
    {
        $application = FactoryHelpers::factory('applications')->create(['target' => 'Assister']);

        Bus::fake(FlowCompleted::class);

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "test-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_application()
    {
        Bus::fake(FlowCompleted::class);

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => 'xxxxxx-xxxx-xxxx',
                'assister' => "nodifi-referral-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_if_target_is_lender()
    {
        $application = FactoryHelpers::factory('applications')->create(['target' => 'Lender']);

        Bus::fake(FlowCompleted::class);

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "nodifi-referral-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Bus::assertNotDispatched(FlowCompleted::class);
    }
  
}
