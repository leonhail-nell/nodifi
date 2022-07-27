<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Jobs\LenderSubmitApplication;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Lenders\NowFinance\SubmitApplication;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class LenderSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_submit_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->id === $application->id && $job->application->status === ApplicationStatus::draft()->value && $job->application->stage === ApplicationStage::submittingToTarget()->value;
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(ApplicationStatus::draft()->value, $application->status);
            $this->assertSame(ApplicationStage::submittingToTarget()->value, $application->stage);
        });
    }

    /** @test */
    public function it_can_submit_lender_application_when_selected_lender_is_inactive_in_lender_submissions()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->states(['target-lender', 'with-inactive-lenderSubmissions'])->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );
        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->id === $application->id && $job->application->status === ApplicationStatus::draft()->value && $job->application->stage === ApplicationStage::submittingToTarget()->value;
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(ApplicationStatus::draft()->value, $application->status);
            $this->assertSame(ApplicationStage::submittingToTarget()->value, $application->stage);
        });
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_selected_lender_is_active_in_lender_submissions()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->states(['target-lender', 'with-active-lenderSubmissions'])->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertTrue($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance')->isNotEmpty());
        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_lender_does_not_exists()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-nezuko-money',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['lender' => ['The selected lender is invalid.']],
            ])
            ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_application_guid_is_incorrect()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->id,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['application' => ['The selected application is invalid.']],
            ])
            ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_requires_lender_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['lender' => ['The lender field is required.']],
            ])
            ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_requires_application_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['application' => ['The application field is required.']],
            ])
            ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_requires_lender_application_target_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertSame(ApplicationTarget::lender()->value, $application->fresh()->target);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->id === $application->id && $job->application->status === ApplicationStatus::draft()->value && $job->application->stage === ApplicationStage::submittingToTarget()->value;
        });

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(ApplicationStatus::draft()->value, $application->status);
            $this->assertSame(ApplicationStage::submittingToTarget()->value, $application->stage);
        });
    }

    /** @test */
    public function it_does_create_a_new_lender_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance')->isNotEmpty());

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->id === $application->id && $job->application->status === ApplicationStatus::draft()->value && $job->application->stage === ApplicationStage::submittingToTarget()->value;
        });
    }

    /** @test */
    public function it_does_update_stage_of_the_application_upon_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertSame(ApplicationStage::submittingToTarget()->value, $application->fresh()->stage);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->id === $application->id && $job->application->status === ApplicationStatus::draft()->value && $job->application->stage === ApplicationStage::submittingToTarget()->value;
        });
    }

    /** @test */
    public function it_will_not_update_stage_of_the_application_if_invalid_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-money-bank',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['lender' => ['The selected lender is invalid.']],
            ])
            ->assertStatus(422);

        $this->assertTrue($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance')->isEmpty());
        $this->assertSame(ApplicationStage::active()->value, $application->fresh()->stage);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_disallows_submitting_a_lender_application_when_the_user_cannot_access()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->states(['owned', 'target-lender'])->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_disallows_assister_target_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-assister')->create();

        $this
             ->postJson(route('run-service', 'lender-submit'), [
                 'data' => [
                     'application' => $application->guid,
                     'lender' => 'api-personal-now-finance',
                 ],
             ], $this->authenticateAs($this->resolveActor('admin')))
             ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->get()->isEmpty());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_restores_application_state_on_failed_lender_submission()
    {
        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('target-lender')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($application->fresh(), function (Application $application) {
            $this->assertSame('Draft', $application->status);
            $this->assertSame('Submission to Target Failed', $application->stage);
        });

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );
    }
}
