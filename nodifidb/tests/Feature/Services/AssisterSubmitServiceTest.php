<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\AssisterSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use Illuminate\Support\Facades\Bus;
use Tests\Fakes\Nodifi\Assisters\FlowCompleted as FakeFlowCompleted;

/**
 * @group Services
 */
class AssisterSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_submit_assister_to_an_application()
    {   
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states([
            'with-flowStatuses', 
            'target-assister'
        ])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        $this->assertTrue($application->assisterSubmissions()->active()->exists());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit' && $e->application->is($application);
        });    

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->id === $application->id;
                // && $job->application->status == 'Review'
                // && $job->application->stage == 'Application Review';
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_assister_slug()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake([TriggeredService::class]);
        
        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "test-hub",
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_application()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => 'xxxxxx-xxxx-xxxx',
                'assister' => "nodifi-referral-hub",
                'flow' => "flow-test"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_existing_active_assister_submission()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        FactoryHelpers::factory('assister-submissions')->state('active')->create([
            'assister_id' => 1
        ])->application()->associate($application)->save();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "nodifi-referral-hub",
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        $this->assertTrue($application->assisterSubmissions()->active()->exists());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_does_create_a_new_assister_submission()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

        $this->assertTrue($application->assisterSubmissions()->active()->exists());   

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit' && $e->application->is($application);
        });    

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->id === $application->id;
                // && $job->application->status->isDraft()
                // && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_does_updates_stage_of_the_application_upon_submission()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

        $this->assertTrue($application->where('stage', ApplicationStage::submittingToTarget())->exists());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit' && $e->application->is($application);
        });    

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->id === $application->id;
                // && $job->application->status == 'Review'
                // && $job->application->stage == 'Application Review';
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_the_user_cannot_access()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses','target-assister', 'owned'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "nodifi-referral-hub",
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_will_not_update_status_and_stage_if_invalid_application()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->state('with-flowStatuses')->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->id,
                'assister' => "nodifi-referral-hub",
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        $this->assertFalse($application->where('status', 'Draft')->where('stage', 'Submitting to Target')->exists());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);

    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_related_flow()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "nodifi-referral-hub",
                'flow' => 'test-flow'
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_requires_an_assister_to_submit_the_assister()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_requires_a_flow_to_submit_the_assister()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => "nodifi-referral-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_requires_an_application_to_submit_the_assister()
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister'])->create();

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'flow' => $application->flowStatuses[0]->flow->slug,
                'assister' => "nodifi-referral-hub"
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_will_update_external_reference_when_assister_submission_succeeded()
    {
        Event::fake(TriggeredService::class);

        $this->app->bind(FlowCompleted::class, function ($param) {
            return new FakeFlowCompleted($param['application'], $param['flow'], $param['auth'], $param['ip'], $param['client'], true);
        });

        $application = FactoryHelpers::factory('applications')->states([
            'with-flowStatuses',
            'target-assister'
        ])->create();

       $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit' && $e->application->is($application);
        });    

        tap($application->assisterSubmission()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame("test_sf_object_id", $assisterSubmission->external_reference);
        });
    }
  
}
