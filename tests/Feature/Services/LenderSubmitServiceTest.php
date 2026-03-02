<?php

declare(strict_types=1);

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
use App\Nodifi\Services\LenderSubmitService;
use App\User;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Spatie\Enum\Phpunit\EnumAssertions;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    MocksSnowflakes::class,
)->group('Services', 'ApplicationSubmitService', 'Lenders', 'LenderSubmit', 'LenderConnectors');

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

/**
 * Helper to create a Passport-authenticated request for LenderSubmitService.
 */
function makeAuthenticatedRequest(User $user): Request
{
    $request = Request::create('/');
    $request->setUserResolver(fn () => $user);

    return $request;
}

test('submit is sync when target is assister', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
    $this->assertSame('Lender Submission Successful', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
    $this->assertSame('Lender Submission Dispatched', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->withInactiveLenderSubmissionsNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );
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

it('cannot submit lender application when application guid is incorrect', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    /** @var Application $application */
    $application = Application::factory()->withLoanSelectedLenderNowFinance()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->id,
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected ValidationException');
    } catch (\Illuminate\Validation\ValidationException $e) {
        expect($e->errors())->toHaveKey('application');
    }

    $this->assertEmpty($application->lenderSubmissions()->get());
    $this->assertNull($application->submitted_to_lender_date);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(LenderSubmitApplication::class);
});

it('requires application when submitting a lender application', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoanSelectedLenderNowFinance()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [],
    ], false);

    try {
        $service->run();
        $this->fail('Expected ValidationException');
    } catch (\Illuminate\Validation\ValidationException $e) {
        expect($e->errors())->toHaveKey('application');
    }

    $this->assertEmpty($application->lenderSubmissions()->get());
    $this->assertNull($application->submitted_to_lender_date);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(LenderSubmitApplication::class);
});

it('does create a new lender submission', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);
    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    $this->assertTrue(
        $application->getActiveLenderSubmissionFromLender($lender)->lender->is($lender)
    );

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

    Bus::assertDispatched(LenderSubmitApplication::class, function (LenderSubmitApplication $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isReview()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('does update stage of the application upon submission when target is lender', function (): void {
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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    EnumAssertions::assertSameEnum(ApplicationStage::submittingToTarget(), $application->fresh()->stage);
    $this->assertNull($application->submitted_to_lender_date);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], true);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

    tap($application->getActiveLenderSubmissionFromLender($lender), function (LenderSubmission $lenderSubmission) {
        $this->assertSame("reference-{$lenderSubmission->application->id}", $lenderSubmission->external_reference);

        $this->assertTrue(Date::today()->isSameDay($lenderSubmission->application->submitted_to_lender_date));
    });
});

it('will update application target to lender when target is null', function (): void {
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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $user = $this->resolveActor('user');
    Passport::actingAs($user);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($user);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();
})->throws(HttpException::class);

it('disallows submitting a lender application when the user is guest', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = Request::create('/');

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();
})->throws(HttpException::class);

it('restores application on failed submission', function (): void {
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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        $this->assertNull($application->submitted_to_lender_date);
    });

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

    Mail::assertSent(SendMail::class);
});

it('marks active lender submission into inactive when submitting to different lender', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoanSelectedLenderSocietyOne()->withActiveLenderSubmissionsNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->societyOne()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertEquals(2, $application->lenderSubmissions()->count());

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );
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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
    $this->assertSame('Lender Submission Successful', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->approved()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertEqualsCanonicalizing([
        'message' => $service->responseData['message'],
        'data' => [
            'lender-submission-id' => $application->lenderSubmissions->last()->id,
            'application-id' => $application->id,
            'lender-id' => $application->lenderSubmissions->last()->lender->id,
            'external-reference' => "reference-{$application->id}",
        ],
    ], $service->responseData);

    $this->assertSame('Lender Submission Successful', (string) $service->responseData['message']);

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->submitted()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
    $this->assertSame('Lender Submission Failed', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});

it('restore lender submission state on dispatched when submission is async', function (): void {
    Event::fake(TriggeredService::class);
    Bus::fake(LenderSubmitApplication::class);

    $lender = Lender::firstWhere('slug', LenderSlug::NowFinance->value);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->withLoanSelectedLenderNowFinance()->create();

    $application->owner->ownedConnectors()->save(
        Connector::factory()->active()->nowFinance()->make()
    );

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertNotEmpty($application->getActiveLenderSubmissionFromLender($lender));
    $this->assertSame('Lender Submission Dispatched', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertSame(1, $application->lenderSubmissions->last()->active);
    $this->assertSame('Lender Submission Failed', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
    $previousLenderSubmission = LenderSubmission::factory()->submissionFailedActiveLenderNowFinance()->create();
    $previousLenderSubmission->application()->associate($application)->save();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $message = (string) ($service->responseData['message'] ?? '');

    $this->assertEquals(1, $application->lenderSubmissions()->active()->count());
    $this->assertSame(0, $previousLenderSubmission->fresh()->active);
    $this->assertSame('Lender Submission Successful', $message);

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
            'lender' => $lender,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $response = (string) ($service->responseData['message'] ?? '');

    $this->assertSame('Lender Submission Failed', $response);
    $this->assertSame(0, $application->flowStatuses->where(['completed' => 1])->count());

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
            'lender' => 'api-personal-society-one',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('Lender Submission Failed', (string) ($service->responseData['message'] ?? ''));
    $this->assertSame(
        'Applicant does not meet lending criteria, please find an alternate lender',
        data_get($service->responseData, 'data.external-data.message')
    );

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.lenderSubmit'
    );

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

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetAssister()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    /** @var \App\Models\Application\LenderSubmission $previousLenderSubmission */
    $previousLenderSubmission = LenderSubmission::factory()->submissionFailedActiveLenderNowFinance()->create();
    $previousLenderSubmission->application()->associate($application)->save();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $message = (string) ($service->responseData['message'] ?? '');

    expect($message)->toBe('Lender Submission Successful');
    expect($application->lenderSubmissions()->active()->count())->toBe(1);
    expect($previousLenderSubmission->fresh()->active)->toBe(0);
    expect($application->lenderSubmissions->last()->status)->toBe(LenderSubmissionStatus::lenderSubmissionSuccessful());
});

it('allows to resubmit even with existing successful submission', function (): void {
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
    $previousLenderSubmission = LenderSubmission::factory()->activeLender(LenderSlug::NowFinance)->create();
    $previousLenderSubmission->application()->associate($application)->save();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $message = (string) ($service->responseData['message'] ?? '');

    expect($message)->toBe('Lender Submission Successful');
    expect($application->lenderSubmissions()->active()->count())->toBe(1);
    expect($previousLenderSubmission->fresh()->active)->toBe(0);
    expect($application->lenderSubmissions->last()->status)->toBe(LenderSubmissionStatus::lenderSubmissionSuccessful());
});

it('resets application status on failed submission', function (): void {
    $this->mockGuzzle([
        new Response(200),
    ]);

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application'], false);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->withCreditOfficer()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = makeAuthenticatedRequest($admin);

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $message = (string) ($service->responseData['message'] ?? '');

    expect($message)->toBe('Lender Submission Failed');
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
