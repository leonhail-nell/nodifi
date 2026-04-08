<?php

declare(strict_types=1);

use App\Actions\Applications\SubmitToLender;
use App\Enums\LenderSlug;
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
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Mail;
use Mockery\MockInterface;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksGuzzle;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
)->group('Actions', 'SubmitToLender', 'Lenders', 'LenderConnectors');

beforeEach(function () {
    $this->travelTo('2022-08-29');

    config([
        'app.tenant_key' => 'base64:'.base64_encode(str_repeat('a', 32)),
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
});

test('submit is sync when target is assister', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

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
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

        $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
        $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
    });
});

test('submit is async when target is lender', function (): void {
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);

        $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('can submit lender application when selected lender is inactive in lender submissions', function (): void {
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withInactiveLenderSubmissionsNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);
        $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('does create a new lender submission', function (): void {
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertTrue(
        $application->getActiveLenderSubmissionFromLender($lender)->lender->is($lender)
    );

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('does update stage of the application upon submission when target is lender', function (): void {
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create([
        'status' => null,
        'stage' => null,
    ]);

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->fresh()->stage);
    $this->assertNull($application->submitted_to_lender_date);

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('will update external reference when lender submission succeeded', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], true);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    tap($application->getActiveLenderSubmissionFromLender($lender), function (LenderSubmission $lenderSubmission) {
        $this->assertSame("reference-{$lenderSubmission->application->id}", $lenderSubmission->external_reference);

        $this->assertTrue(Date::today()->isSameDay($lenderSubmission->application->submitted_to_lender_date));
    });
});

it('will update application target to lender when target is null', function (): void {
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create([
        'target' => null,
    ]);

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('disallows submitting a lender application when the user cannot access', function (): void {
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $user = $this->resolveActor('user');

    app(SubmitToLender::class)->__invoke(application: $application, user: $user);
})->throws(AuthorizationException::class);

it('restores application on failed submission', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    Mail::fake();

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withFlowStatuses()
        ->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        $this->assertNull($application->submitted_to_lender_date);
    });

    Mail::assertSent(SendMail::class);
});

it('marks active lender submission into inactive when submitting to different lender', function (): void {
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderSocietyOne()->withActiveLenderSubmissionsNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->societyOne()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertEquals(2, $application->lenderSubmissions()->count());

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
        $this->assertNull($application->submitted_to_lender_date);
    });

    tap($application->lenderSubmissions()->first()->fresh(), function (LenderSubmission $lenderSubmission) {
        $this->assertSame(0, $lenderSubmission->active);
    });
});

it('does not update application target status stage when target is assister', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

        $this->assertSame('api-personal-now-finance', $application->loan->selected_lender_quote_algorithm_slug);
        $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
    });
});

it('restore lender submission state on successful and return data when submission is sync', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->approved()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::approved(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

        $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
    });
});

it('restore lender submission state and return message on failed when submission is sync', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->submitted()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('restore lender submission state on dispatched when submission is async', function (): void {
    Bus::fake(LenderSubmitApplication::class);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionDispatched(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('does not reset active to zero on failed submission', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertSame(1, $application->lenderSubmissions->last()->active);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('allows to resubmit same lender when the previous lender submission is failed', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
    $previousLenderSubmission = LenderSubmission::factory()->submissionFailedActiveLenderNowFinance()->create();
    $previousLenderSubmission->application()->associate($application)->save();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertSame(0, $previousLenderSubmission->fresh()->active);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

        $this->assertTrue(Date::today()->isSameDay($application->submitted_to_lender_date));
    });
});

it('will send an email if has an error in pre load api', function (
    string $lender,
    string $withLender,
    string $applicationType,
    $lenderClass,
): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    Mail::fake();

    $this->app->bind($lenderClass, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    $states = [
        'owned',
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

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    $this->assertSame(0, $application->flowStatuses->where(['completed' => 1])->count());

    Mail::assertSent(SendMail::class);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
})->with('lenderProvider');

it('should display external message when error encountered using society one', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    Mail::fake();

    $this->app->bind(SocietyOneSubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    $states = [
        'owned',
        'targetAssister',
        'withFlowStatuses',
        'withLoanSelectedLenderSocietyOne',
    ];

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->states($states)->create();

    $application->loan->update(['selected_lender_quote_algorithm_slug' => 'api-personal-society-one']);

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    Mail::assertSent(SendMail::class);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('allows to resubmit a lender when the previous lender submission is failed', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
    $previousLenderSubmission = LenderSubmission::factory()->submissionFailedActiveLenderNowFinance()->create();
    $previousLenderSubmission->application()->associate($application)->save();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    expect($application->lenderSubmissions()->active()->count())->toBe(1);
    expect($previousLenderSubmission->fresh()->active)->toBe(0);
    expect($application->lenderSubmissions->last()->status)->toBe(LenderSubmissionStatus::lenderSubmissionSuccessful());
});

it('allows to resubmit even with existing successful submission', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $this->travelTo('2022-08-29');

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
    $previousLenderSubmission = LenderSubmission::factory()->activeLender(LenderSlug::NowFinance)->create();
    $previousLenderSubmission->application()->associate($application)->save();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    expect($application->lenderSubmissions()->active()->count())->toBe(1);
    expect($previousLenderSubmission->fresh()->active)->toBe(0);
    expect($application->lenderSubmissions->last()->status)->toBe(LenderSubmissionStatus::lenderSubmissionSuccessful());
});

it('resets application status on failed submission', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    expect($application->refresh()->status)->toBe(ApplicationStatus::new());
    expect($application->refresh()->stage)->toBe(ApplicationStage::new());
});

dataset('lenderProvider', function () {
    yield 'Now Finance' => ['api-personal-now-finance', 'withLoanSelectedLenderNowFinance', '', SubmitApplication::class];

    yield 'Plenti' => ['api-personal-plenti', 'withLoanSelectedLenderPlenti', 'consumerIndividual', PlentiSubmitApp::class];

    yield 'Society One' => ['api-personal-society-one', 'withLoanSelectedLenderSocietyOne', '', SocietyOneSubmitApplication::class];

    yield 'Pepper Commercial' => ['nod-asset-pepper', 'withLoanSelectedLenderPepperCommercial', '', PepperSubmitCommercialApp::class];

    yield 'Pepper Consumer' => ['nod-asset-pepper-consumer', 'withLoanSelectedLenderPepperConsumer', '', PepperSubmitConsumerApp::class];
});
