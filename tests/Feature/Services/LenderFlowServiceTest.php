<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Events\Services\TriggeredService;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Services\LenderFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('resolves the application lender flow when credentials exist', function (
    string $credentialClass,
    array $settings,
    string $lender,
    string $connectorType,
    string $flow,
) {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

    updateToPersonalLoanAndLender($application, $lender);

    tap($application->owner->ownedConnectors()->create([
        'settings' => call_user_func_array([$credentialClass, 'make'], [$settings]),
    ]), function (Connector $connector) use ($connectorType) {
        $connector->type()->associate(
            ConnectorType::firstWhere('slug', $connectorType)
        )->save();
    });

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame($flow, $service->responseData['flow']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
})->with('lenderFlowProvider');

it('handles inactive credentials', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

    updateToPersonalLoanAndLender($application, 'api-personal-now-finance');

    tap($application->owner->ownedConnectors()->forceCreate([
        'settings' => NowFinance::make(['token-key' => 'the user token key']),
        'deleted_at' => Date::now(),
    ]), function (Connector $connector) {
        $connector->type()->associate(
            ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE)
        )->save();
    });

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noActiveCredentials()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

it('requires an application', function () {
    Event::fake(TriggeredService::class);

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => '',
    ], false);

    try {
        $service->run();
        $this->fail('Expected ValidationException');
    } catch (ValidationException $e) {
        expect($e->errors())->toHaveKey('application');
    }

    Event::assertNotDispatched(TriggeredService::class);
});

it('handles missing credentials', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

    updateToPersonalLoanAndLender($application, 'api-personal-now-finance');

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noActiveCredentials()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

it('handles no selected lender quote algorithm', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

    updateToPersonalLoanAndLender($application, null);

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noLenderSelected()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

it('handles no associated connector type', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

    LenderQuoteAlgorithm::factory()->create([
        'slug' => 'definitely-exists-without-connector-type',
    ]);

    updateToPersonalLoanAndLender($application, 'definitely-exists-without-connector-type');

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noActiveCredentials()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

it('handles disallowed access', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->create();

    $user = $this->resolveActor('user');
    Passport::actingAs($user);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $user);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();
})->throws(HttpException::class);

it('handles pepper consumer', function () {
    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->targetAssister()
        ->withCreditOfficer()
        ->has(Loan::factory([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
        ])->consumer())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    CalculationEngine::calculateValuesInApplication($application);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('lender-submission-pepper', $service->responseData['flow']);
});

it('handles pepper commercial', function () {
    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->targetAssister()
        ->withCreditOfficer()
        ->has(Loan::factory([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
        ])->commercial())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    CalculationEngine::calculateValuesInApplication($application);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('lender-submission-pepper-commercial', $service->responseData['flow']);
});

it('resolves the application lender flow even null value for lender submission connector type id', function () {
    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPlentiAsset()
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    Connector::factory()->active()->plentiSecured()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->loan->forceFill([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
    ])->save();

    $application->selectionLenderQuoteAlgorithm()->forceFill([
        'lender_submission_connector_type_id' => null,
    ])->save();

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('lender-submission-plenti', $service->responseData['flow']);
});

it('handles no actual lender selected', function () {
    Event::fake(TriggeredService::class);

    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPlentiAsset()
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    Connector::factory()->active()->plentiSecured()->create([
        'owner_user_id' => $actor->id,
    ]);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noLenderSelected()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

it('handles restriction on plenti app type', function () {
    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->targetAssister()
        ->withCreditOfficer()
        ->has(Loan::factory([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
        ])->commercial())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    CalculationEngine::calculateValuesInApplication($application);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();
})->throws(HttpException::class);

it('handles assister application with no lender', function () {
    Event::fake(TriggeredService::class);

    $actor = $this->resolveActor('admin');
    Passport::actingAs($actor);

    $application = Application::factory()
        ->consumerIndividual()
        ->targetAssister()
        ->withLoanSelectedLenderPlentiAsset()
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    Connector::factory()->active()->plentiSecured()->create([
        'owner_user_id' => $actor->id,
    ]);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $actor);

    LenderFlowService::$routeName = 'lender-flow';
    LenderFlowService::$request = $request;

    $service = new LenderFlowService([
        'application' => $application->guid,
    ], false);

    $service->run();

    $this->assertSame(422, $service->responseStatus);
    $this->assertSame(CredentialsException::noLenderSelected()->getMessage(), $service->responseData['message']);

    Event::assertDispatched(
        TriggeredService::class,
        fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
    );
});

function applicationTargetProvider(): iterable
{
    yield 'Assister' => ['target-assister'];

    yield 'Other' => ['target-other'];

    yield 'None' => ['target-none'];
}

dataset('lenderFlowProvider', function () {
    yield 'Now Finance' => [
        NowFinance::class,
        ['token-key' => 'connector token key'],
        'api-personal-now-finance',
        'connector-submission-now-finance',
        'lender-submission-now-finance',
    ];

    yield 'Plenti - Unsecured' => [
        PlentiUnsecured::class,
        ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
        'api-personal-plenti',
        'connector-submission-plenti-unsecured',
        'lender-submission-plenti',
    ];

    yield 'Society One' => [
        SocietyOne::class,
        ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
        'api-personal-society-one',
        'connector-submission-society-one',
        'lender-submission-society-one',
    ];
});

function updateToPersonalLoanAndLender(Application $application, ?string $lender): void
{
    $application->loan->update([
        'loan_type' => 'Unsecured',
        'selected_lender_quote_algorithm_slug' => $lender,
    ]);

    CalculationEngine::calculateValuesInApplication($application);
}
