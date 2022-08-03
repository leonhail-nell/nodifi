<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\AssisterSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Services\MappingService;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use Illuminate\Support\Facades\Bus;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\Fakes\Nodifi\Salesforce\FakeMappingService;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;

/**
 * @group Services
 */
class AssisterSubmitServiceTest extends TenantedTestCase
{
    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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

    // /** @test */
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
    public function it_will_update_the_status_and_target_if_submission_is_successful()
    {   
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister', 'consumer-individual'])->create();

        $data = ['data' => ['type' => 'application', 'id' => $application->id]];
        
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));

        $this->app->bind(SalesforceDataController::class, fn ($app, $data) => new FakeSalesforceController(true));

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.assisterSubmit'
        );

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame("fake-sf-id", $assisterSubmission->external_reference);
            $this->assertArrayHasKey('sf-lead',$assisterSubmission->external_data);
            $this->assertArrayHasKey('sf-application-number',$assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(ApplicationStatus::review()->value, $application->status);
            $this->assertSame(ApplicationStage::applicationReview()->value, $application->stage);
        });

    }

    /** @test */
    public function it_will_update_the_status_and_stage_if_submission_is_failed()
    {   
        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states(['with-flowStatuses', 'target-assister', 'consumer-individual'])->create();

        $data = ['data' => ['type' => 'application', 'id' => $application->id]];
        
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));

        $this->app->bind(SalesforceDataController::class, fn ($app) => new FakeSalesforceController(false));

        $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses[0]->flow->slug
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.assisterSubmit'
        );

        $this->assertEquals(0, $application->assisterSubmissions()->active()->count());

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(ApplicationStatus::draft()->value, $application->status);
            $this->assertSame(ApplicationStage::submissionToTargetFailed()->value, $application->stage);
        });

    }
  
}
