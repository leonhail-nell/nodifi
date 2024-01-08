<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Http\Controllers\SalesforceDataController;
use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\Nectar\FlowCompleted as NectarFlowCompleted;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Calculation;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Services\MappingService;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Fakes\Nodifi\Salesforce\FakeMappingService;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group ApplicationSubmitService
 * @group AssisterSubmit
 */
class AssisterSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_submit_an_application_to_an_assister(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertEqualsCanonicalizing([
                'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
            ], $assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_assister_slug(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake([TriggeredService::class]);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'test-hub',
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_existing_application(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => 'xxxxxx-xxxx-xxxx',
                    'flow' => 'flow-test',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_existing_active_assister_submission(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        AssisterSubmission::factory()->active()->create([
            'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
        ])->application()->associate($application)->save();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_for_b2c_invite_flows_when_not_from_tick_n_flick(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatusesInviteFlowTag()->create();

        // dd($application->leads->first());
        // dd($application->flowStatuses->first()->flow->tags->first()->toArray());

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_allows_submitting_to_assister_for_b2c_invite_flows_when_is_from_tick_n_flick(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatusesInviteFlowTag()->withTickNFlick()->create();

        // dd($application->leads->first());
        // dd($application->flowStatuses->first()->flow->tags->first()->toArray());

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        Event::assertDispatched(TriggeredService::class);
        Bus::assertDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_does_create_a_new_assister_submission(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_will_update_status_and_stage_while_service_is_running(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        $this->assertTrue($application->where('stage', ApplicationStage::submittingToTarget())->exists());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->id === $application->id
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_if_guest_user(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->owned()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_will_not_update_status_and_stage_if_applications_target_is_not_set(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->id,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertFalse($application->where([
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::submittingToTarget(),
        ])->exists());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_non_related_flow(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'nodifi-referral-hub',
                    'flow' => 'test-flow',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_requires_a_flow_to_submit_the_assister(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_requires_an_application_to_submit_the_assister(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_will_update_the_status_and_stage_if_submission_is_failed(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(false));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->targetAssister()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.assisterSubmit'
        );

        $this->assertTrue($application->assisterSubmissions()->active()->doesntExist());

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submissionToTargetFailed(), $application->stage);
        });
    }

    /** @test */
    public function it_will_create_file_note_if_marketing_flow(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatusesMarketingFlow()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertSame('fake-sf-File_Note__c-id-'.$assisterSubmission->application->id, data_get($assisterSubmission->external_data, 'sf-file-note'));
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_will_create_frontend_submission_if_lead_is_created(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatusesMarketingFlow()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertSame('fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id, data_get($assisterSubmission->external_data, 'sf-frontend-submission'));
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_will_update_target_to_assister(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->create([
            'target' => ApplicationTarget::lender(),
        ]);

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        });

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_will_push_to_sf_if_application_is_b2c_and_has_related_tick_n_flick(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

        $application->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        AssisterSubmission::factory()->active()->create([
            'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
        ])->application()->associate($application)->save();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, data_get($assisterSubmission->external_data, 'sf-lead'));
            $this->assertSame('fake-enquiry-number', data_get($assisterSubmission->external_data, 'sf-application-number'));
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_will_not_push_to_sf_if_application_is_b2c_and_has_related_scenario(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

        $application->leads()->save(
            Lead::factory()->scenario()->make()
        );

        AssisterSubmission::factory()->active()->create([
            'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
        ])->application()->associate($application)->save();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Bus::assertNotDispatched(FlowCompleted::class);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
        });
    }

    /** @test */
    public function it_will_not_push_to_sf_if_application_is_b2c_and_no_related_lead(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertTrue($application->assisterSubmissions()->active()->doesntExist());

        Bus::assertNotDispatched(FlowCompleted::class);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
        });
    }

    /** @test */
    public function it_will_push_to_sf_if_application_is_b2b_and_expanded_scenario(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetAssister()->withFlowStatuses()->consumerIndividual()->create();

        $application->leads()->save(
            Lead::factory()->scenario()->make()
        );

        AssisterSubmission::factory()->active()->create([
            'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
            'external_data' => [
                'sf-case' => 'test-case-id',
            ],
        ])->application()->associate($application)->save();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertEqualsCanonicalizing([
                'sf-case' => 'test-case-id',
                'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
            ], $assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_will_return_200_status_if_the_payload_has_set_target_only_equals_to_1(): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake([TriggeredService::class]);

        $application = Application::factory()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'set-target-only' => 1,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /**
     * @test
     *
     * @dataProvider invalidSetTargetOnlyProvider
     */
    public function it_will_return_422_status_if_the_payload_has_set_target_only_but_the_value_is_not_equals_to_1($setTargetOnly): void
    {
        Bus::fake(FlowCompleted::class);
        Event::fake([TriggeredService::class]);

        $application = Application::factory()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'set-target-only' => $setTargetOnly,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Bus::assertNotDispatched(FlowCompleted::class);
    }

    /** @test */
    public function it_can_submit_an_application_to_an_assister_and_ignore_the_set_target_only_value(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'nodifi-referral-hub',
                    'flow' => $application->flowStatuses->first()->flow->slug,
                    'set-target-only' => 0,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertEqualsCanonicalizing([
                'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
            ], $assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_cannot_set_application_target_via_set_target_only_argument_without_authorisation(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'set-target-only' => 1,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        EnumAssertions::assertSameEnum($application->fresh()->target, ApplicationTarget::lender());
    }

    public function invalidSetTargetOnlyProvider(): array
    {
        return [
            'Zero' => [0],
            'Two' => [2],
            'Null' => [null],
            'String' => ['Not one'],
        ];
    }

    /** @test */
    public function it_can_submit_an_application_with_flow_group(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'nodifi-referral-hub',
                    'flow' => substr($application->flowStatuses->first()->flow->slug, 0, 1),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);
            $this->assertEqualsCanonicalizing([
                'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
            ], $assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_disallows_submitting_to_assister_with_a_non_default_assister_hub(): void
    {
        config(['tenants.nodifitestingtenant.assisters.default' => 'nodifi-referral-hub']);

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'nectar-referral-hub',
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_allows_submitting_to_assister_with_a_default_assister_hub(): void
    {
        config(['tenants.nodifitestingtenant.assisters.default' => 'nectar-referral-hub']);

        Bus::fake(FlowCompleted::class);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'assister' => 'nectar-referral-hub',
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        Event::assertDispatched(TriggeredService::class);
    }

    /**
     * @test
     *
     * @dataProvider assisterProvider
     */
    public function it_dispatches_the_correct_job_of_assister(
        string $config,
        $jobClass
    ): void {
        config(['tenants.nodifitestingtenant.assisters.default' => $config]);

        Bus::fake($jobClass);
        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(200);

        Event::assertDispatched(TriggeredService::class);
        Bus::assertDispatched($jobClass);
    }

    public function assisterProvider(): array
    {
        return [
            'Nectar' => ['nectar-referral-hub', NectarFlowCompleted::class],
            'Nodifi' => ['nodifi-referral-hub', FlowCompleted::class],
        ];
    }

    /** @test */
    public function it_can_create_opportunity_record_in_salesforce_if_assister_is_nectar(): void
    {
        config(['tenants.nodifitestingtenant.assisters.default' => 'nectar-referral-hub']);

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
            return $e->eventName === 'run.assisterSubmit'
                && $e->application->is($application);
        });

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            $this->assertSame('fake-sf-Opportunity-id', $assisterSubmission->external_reference);
            $this->assertEqualsCanonicalizing([
                'sf-opportunity' => 'fake-sf-Opportunity-id',
                'sf-application-number' => 'fake-opp-number',
            ], $assisterSubmission->external_data);
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(now()->format('Y-m-d'), $application->submitted_to_assister_date->toDateString());
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    }

    /** @test */
    public function it_will_catch_error_and_send_email_before_sending_data_to_salesforce(): void
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService(false));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(false));

        Mail::fake();
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->withFlowStatusesInviteFlowTag()
            ->withTickNFlick()
            ->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        ray($application->assisterSub);

        Event::assertDispatched(TriggeredService::class);
        Mail::assertSent(SendMail::class);
    }

    /** @test */
    public function it_will_create_two_different_lead_for_same_applicant()
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        $application2 = Application::factory()->withFlowStatuses()->consumerIndividual()->create();
        $application2->loan->update(['requested_required_loan_amount' => 45000]);

        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true, false, $application2->loan->requested_required_loan_amount));

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application2->guid,
                    'flow' => $application2->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application2->assisterSubmissions()->active()->count());

        $this->assertEquals(2, Calculation::where('application_name', $application->calculation->application_name)->count());
        $this->assertNotEquals($application->assisterSubmissions()->active()->first()->external_reference, $application2->assisterSubmissions()->active()->first()->external_reference);
    }
}
