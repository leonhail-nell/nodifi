<?php

namespace Tests\Feature\Services;

use App\Enums\LenderSlug;
use App\Events\Services\TriggeredService;
use App\Jobs\LenderSubmitApplication;
use App\Lenders\Integrations\NowFinance\SubmitApplication;
use App\Lenders\Integrations\Pepper\Commercial\SubmitApplication as PepperSubmitCommercialApp;
use App\Lenders\Integrations\Pepper\Consumer\SubmitApplication as PepperSubmitConsumerApp;
use App\Lenders\Integrations\Plenti\SubmitApplication as PlentiSubmitApp;
use App\Lenders\Integrations\SocietyOne\SubmitApplicationFactory as SocietyOneSubmitApplication;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\User;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Mockery\MockInterface;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group ApplicationSubmitService
 * @group Lenders
 * @group LenderSubmit
 * @group LenderConnectors
 */
class LenderSubmitServiceTest extends TenantedTestCase
{
    use MocksGuzzle;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services' => [
                'now-finance' => [
                    'token-key' => 'lender submit token key',
                ],

                'plenti' => [
                    'partner-personal-id' => 'lender submit partner personal id',
                    'partner-asset-id' => 'lender submit partner asset id',
                ],

                'society-one' => [
                    'aggregator-id' => 'lender submit aggregator id',
                    'broker-id' => 'lender submit broker id',
                    'api-key' => 'lender submit api key',
                ],
            ],
        ]);
    }

    /** @test */
    public function submit_is_sync_when_target_is_assister(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $this->travelTo('2022-08-29');

        Event::fake(TriggeredService::class);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        $this->mock(Client::class, function (MockInterface $mock) {
            $mock->shouldReceive('request')->once()->with('POST', 'http://localhost/test-endpoint', [
                'json' => [
                    'token_key' => 'lender submit token key',
                ],
            ])->andReturn(new Response(200, [], 'OK'));
        });

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
        $this->assertSame('Lender Submission Successful', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

            $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
            $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
        });
    }

    /** @test */
    public function submit_is_async_when_target_is_lender(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);
        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
        $this->assertSame('Lender Submission Dispatched', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);

            $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_can_submit_lender_application_when_selected_lender_is_inactive_in_lender_submissions(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);
        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withInactiveLenderSubmissionsNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );
        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);
            $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_selected_lender_is_active_in_lender_submissions(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);
        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withActiveLenderSubmissionsNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $existingLenderSubmission = $application->lenderSubmissions()->first();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(400);

        $this->assertTrue(
            $application->getActiveLenderSubmissionFromLender($lender)->is($existingLenderSubmission)
        );
        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_application_guid_is_incorrect(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = Application::factory()->withLoanSelectedLenderNowFinance()->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors([
                'application',
            ])
            ->assertStatus(422);

        $this->assertEmpty($application->lenderSubmissions()->get());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_requires_application_when_submitting_a_lender_application(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->withLoanSelectedLenderNowFinance()->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors([
                'application',
            ])
            ->assertStatus(422);

        $this->assertEmpty($application->lenderSubmissions()->get());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_does_create_a_new_lender_submission(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);
        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue(
            $application->getActiveLenderSubmissionFromLender($lender)->lender->is($lender)
        );

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_does_update_stage_of_the_application_upon_submission_when_target_is_lender(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create([
            'status' => null,
            'stage' => null,
        ]);

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->fresh()->stage);
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });
    }

    /** @test */
    public function it_will_update_external_reference_when_lender_submission_succeeded(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        $this->travelTo('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], true);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->getActiveLenderSubmissionFromLender($lender), function (LenderSubmission $lenderSubmission) {
            $this->assertSame("reference-{$lenderSubmission->application->id}", $lenderSubmission->external_reference);

            $this->assertTrue(Date::today()->isSameDay($lenderSubmission->application->submitted_to_lender_date));
        });
    }

    /** @test */
    public function it_will_update_application_target_to_lender_when_target_is_null(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);
        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create([
            'target' => null,
        ]);

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_disallows_submitting_a_lender_application_when_the_user_cannot_access(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        $this->assertTrue($application->lenderSubmissions()->doesntExist());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_disallows_submitting_a_lender_application_when_the_user_is_guest(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], array_merge($this->authenticateAsGuest(), [
                'X-Request-ID' => 'lender-test',
            ]))
            ->assertForbidden();

        $this->assertTrue($application->lenderSubmissions()->doesntExist());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_restores_application_on_failed_submission(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        Mail::fake();
        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withFlowStatuses()
            ->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submissionToTargetFailed(), $application->stage);
            $this->assertNull($application->submitted_to_lender_date);
        });

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Mail::assertSent(SendMail::class);
    }

    /** @test */
    public function it_marks_active_lender_submission_into_inactive_when_submitting_to_different_lender(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->withLoanSelectedLenderSocietyOne()->withActiveLenderSubmissionsNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->societyOne()->make()
        );

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertEquals(2, $application->lenderSubmissions()->count());

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );
        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
            $this->assertNull($application->submitted_to_lender_date);
        });

        tap($application->lenderSubmissions()->first()->fresh(), function (LenderSubmission $lenderSubmission) {
            $this->assertSame(0, $lenderSubmission->active);
        });
    }

    /** @test */
    public function it_does_not_update_application_target_status_stage_when_target_is_assister(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        $this->travelTo('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
        $this->assertSame('Lender Submission Successful', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

            $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
            $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
        });
    }

    /** @test */
    public function it_restore_lender_submission_state_on_successful_and_return_data_when_submission_is_sync(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        $this->travelTo('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $this->assertEqualsCanonicalizing([
                    'message' => 'Lender Submission Successful',
                    'data' => [
                        'lender-submission-id' => $application->lenderSubmissions->last()->id,
                        'application-id' => $application->id,
                        'lender-id' => $application->lenderSubmissions->last()->lender->id,
                        'external-reference' => "reference-{$application->id}",
                    ],
                ], $response->json());
            });

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

            $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
        });
    }

    /** @test */
    public function it_restore_lender_submission_state_and_return_message_on_failed_when_submission_is_sync(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
        $this->assertSame('Lender Submission Failed', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_restore_lender_submission_state_on_dispatched_when_submission_is_async(): void
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

        $application->owner->ownedConnectors()->save(
            Connector::factory()->active()->nowFinance()->make()
        );

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
        $this->assertSame('Lender Submission Dispatched', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
            return $job->application->is($application)
                && $job->application->status->isDraft()
                && $job->application->stage->isSubmittingToTarget();
        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_does_not_reset_active_to_zero_on_failed_submission(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertSame(1, $application->lenderSubmissions->last()->active);
        $this->assertSame('Lender Submission Failed', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_allows_to_resubmit_same_lender_when_the_previous_lender_submission_is_failed(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        $this->travelTo('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

        /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
        $previousLenderSubmission = LenderSubmission::factory()->submissionFailedActiveLenderNowFinance()->create();
        $previousLenderSubmission->application()->associate($application)->save();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertSame(0, $previousLenderSubmission->fresh()->active);
        $this->assertSame('Lender Submission Successful', $message);

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

            $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
        });
    }

    /**
     * @test
     *
     * @dataProvider lenderProvider
     */
    public function it_will_send_an_email_if_has_an_error_in_pre_load_api(
        string $lender,
        string $withLender,
        string $applicationType,
        $lenderClass
    ): void {
        $this->mockGuzzle([
            new Response(200),
        ]);

        Mail::fake();
        Event::fake(TriggeredService::class);

        $this->app->bind($lenderClass, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], false);
        });

        $states = [
            'targetAssister',
            'withFlowStatuses',
            $withLender,
        ];

        if ($lender == 'api-personal-plenti') {
            array_push($states, $applicationType);
        }

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->states($states)->create();

        $application->loan->update(['selected_lender_quote_algorithm_slug' => $lender]);

        $response = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => $lender,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertSame('Lender Submission Failed', $response);
        $this->assertSame(0, $application->flowStatuses->where(['completed' => 1])->count());

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Mail::assertSent(SendMail::class);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /**
     * @test
     */
    public function it_should_display_external_message_when_error_encountered_using_society_one(): void
    {
        $this->mockGuzzle([
            new Response(200),
        ]);

        Mail::fake();
        Event::fake(TriggeredService::class);

        $this->app->bind(SocietyOneSubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], false);
        });

        $states = [
            'targetAssister',
            'withFlowStatuses',
            'withLoanSelectedLenderSocietyOne',
        ];

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->states($states)->create();

        $application->loan->update(['selected_lender_quote_algorithm_slug' => 'api-personal-society-one']);

        $response = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-society-one',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json();

        $this->assertSame('Lender Submission Failed', $response['message']);
        $this->assertSame('Applicant does not meet lending criteria, please find an alternate lender', data_get($response, 'data.external-data.message'));

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        Mail::assertSent(SendMail::class);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    public function authenticateAs(User $user, string $password = 'secret'): array
    {
        return array_merge(parent::authenticateAs($user, $password), [
            'X-Request-ID' => 'lender-test',
        ]);
    }

    public function lenderProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'withLoanSelectedLenderNowFinance', '', SubmitApplication::class];
        yield 'Plenti' => ['api-personal-plenti', 'withLoanSelectedLenderPlenti', 'consumerIndividual', PlentiSubmitApp::class];
        yield 'Society One' => ['api-personal-society-one', 'withLoanSelectedLenderSocietyOne', '', SocietyOneSubmitApplication::class];
        yield 'Pepper Commercial' => ['nod-asset-pepper', 'withLoanSelectedLenderPepperCommercial', '', PepperSubmitCommercialApp::class];
        yield 'Pepper Consumer' => ['nod-asset-pepper-consumer', 'withLoanSelectedLenderPepperConsumer', '', PepperSubmitConsumerApp::class];
    }
}
