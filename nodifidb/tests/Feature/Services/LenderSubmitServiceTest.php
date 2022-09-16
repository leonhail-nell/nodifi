<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Jobs\LenderSubmitApplication;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Lenders\NowFinance\SubmitApplication;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\TestResponse;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group ApplicationSubmitService
 * @group LenderSubmit
 * @group LenderConnectors
 */
class LenderSubmitServiceTest extends TenantedTestCase
{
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
    public function submit_is_sync_when_target_is_assister()
    {
        Date::setTestNow('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->mock(Client::class, function (MockInterface $mock) {
            $mock->shouldReceive('request')->once()->with('POST', 'https://localhost/test-endpoint', [
                'body' => [
                    'token_key' => 'lender submit token key',
                ],
            ])->andReturn(new Response(200, [], 'OK'));
        });

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
            ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));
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
    public function submit_is_async_when_target_is_lender()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
            ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));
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
    public function it_can_submit_lender_application_when_selected_lender_is_inactive_in_lender_submissions()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
            'with-inactive-lenderSubmissions-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));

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
    public function it_cannot_submit_lender_application_when_selected_lender_is_active_in_lender_submissions()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
            'with-active-lenderSubmissions-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $existingLenderSubmission = $application->lenderSubmissions()->first();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(400);

        $this->assertTrue(
            $application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance')->is($existingLenderSubmission)
        );
        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_when_selected_lender_quote_algorithm_slug_did_not_matched_to_the_active_lender_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
            'with-active-lenderSubmissions-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-society-one',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty(
            $application->getActiveLenderSubmissionFromLenderSlug($application->loan->selected_lender_quote_algorithm_slug)
        );
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_lender_does_not_exist()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan-selected-lender-now-finance')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-nezuko-money',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors([
                'lender',
            ])
            ->assertStatus(422);

        $this->assertEmpty($application->lenderSubmissions()->get());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_cannot_submit_lender_application_when_application_guid_is_incorrect()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan-selected-lender-now-finance')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->id,
                    'lender' => 'api-personal-now-finance',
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
    public function it_requires_lender_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan-selected-lender-now-finance')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors([
                'lender',
            ])
            ->assertStatus(422);

        $this->assertEmpty($application->lenderSubmissions()->get());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_requires_application_when_submitting_a_lender_application()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan-selected-lender-now-finance')->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'lender' => 'api-personal-now-finance',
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
    public function it_does_create_a_new_lender_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));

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
    public function it_does_update_stage_of_the_application_upon_submission_when_target_is_lender()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create([
            'status' => null,
            'stage' => null,
        ]);

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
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
    public function it_will_update_external_reference_when_lender_submission_succeeded()
    {
        Date::setTestNow('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug'], true);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
        );

        tap($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'), function (LenderSubmission $lenderSubmission) {
            $this->assertSame("reference-{$lenderSubmission->application->id}", $lenderSubmission->external_reference);

            $this->assertTrue(Date::today()->isSameDay($lenderSubmission->application->submitted_to_lender_date));
        });
    }

    /** @test */
    public function it_will_update_application_target_to_lender_when_target_is_null()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create([
            'target' => null,
        ]);

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
             ->postJson(route('run-service', 'lender-submit'), [
                 'data' => [
                     'application' => $application->guid,
                     'lender' => 'api-personal-now-finance',
                 ],
             ], $this->authenticateAs($this->resolveActor('admin')))
             ->assertOk();

        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));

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
    public function it_will_not_update_stage_of_the_application_if_invalid_submission()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->state('with-loan-selected-lender-now-finance')
            ->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-money-bank',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors([
                'lender',
            ])
            ->assertStatus(422);

        $this->assertTrue($application->lenderSubmissions()->doesntExist());
        $this->assertNull($application->submitted_to_lender_date);

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
        });
    }

    /** @test */
    public function it_disallows_submitting_a_lender_application_when_the_user_cannot_access()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        $this->assertTrue($application->lenderSubmissions()->doesntExist());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_disallows_submitting_a_lender_application_when_the_user_is_guest()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertTrue($application->lenderSubmissions()->doesntExist());

        Event::assertNotDispatched(TriggeredService::class);
        Bus::assertNotDispatched(LenderSubmitApplication::class);
    }

    /** @test */
    public function it_restores_application_on_failed_submission()
    {
        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states([
                'owned',
                'with-loan-selected-lender-now-finance',
            ])
            ->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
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
    }

    /** @test */
    public function it_marks_active_lender_submission_into_inactive_when_submitting_to_different_lender()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'with-loan-selected-lender-society-one',
            'with-active-lenderSubmissions-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE)->value('id'),
            'active' => true,
            'settings' => [
                'aggregator-id' => 'the user aggregator id',
                'broker-id' => 'the user broker id',
                'api-key' => 'the user api key',
            ],
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-society-one',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());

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
    public function it_does_not_update_application_target_status_stage_when_target_is_assister()
    {
        Date::setTestNow('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
            ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));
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
    public function it_restore_lender_submission_state_on_successful_and_return_data_when_submission_is_sync()
    {
        Date::setTestNow('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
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
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));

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
    public function it_restore_lender_submission_state_and_return_message_on_failed_when_submission_is_sync()
    {
        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
            ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));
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
    public function it_restore_lender_submission_state_on_dispatched_when_submission_is_async()
    {
        Event::fake(TriggeredService::class);
        Bus::fake(LenderSubmitApplication::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $application->owner->ownedConnectors()->forceCreate([
            'owner_user_id' => $application->owner->id,
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'active' => true,
            'settings' => [
                'token-key' => 'the user token key',
            ],
        ]);

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
            ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('message');

        $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
        $this->assertNotEmpty($application->getActiveLenderSubmissionFromLenderSlug('api-personal-now-finance'));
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
    public function it_does_not_reset_active_to_zero_on_failed_submission()
    {
        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug'], false);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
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
    public function it_allows_to_resubmit_same_lender_when_the_previous_lender_submission_is_failed()
    {
        Date::setTestNow('2022-08-29');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
        $previousLenderSubmission = FactoryHelpers::factory('lender-submissions')->state('submission-failed-active-lender-now-finance')->create();
        $previousLenderSubmission->application()->associate($application)->save();

        $message = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'lender' => 'api-personal-now-finance',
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
}
