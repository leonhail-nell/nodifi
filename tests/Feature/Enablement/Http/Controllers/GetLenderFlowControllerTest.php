<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use App\Http\Controllers\Api\Document\GetLendersController;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\CalculationEngine;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLendersController::class, function () {
    it('authorises the endpoint', function () {
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        getJson(route('api.v2.applications.enablement.lender-flow', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();

        Event::assertNotDispatched(TriggeredService::class);
    });

    it('deny the request if application is in a closed state', function () {
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->lost()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-flow', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
    });

    it('returns the relevant lender flow', function (
        string $credentialClass,
        array $settings,
        string $lender,
        string $connectorType,
        string $flow,
    ) {
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        $application->loan->update([
            'loan_type' => 'Unsecured',
            'selected_lender_quote_algorithm_slug' => $lender,
        ]);

        tap($application->owner->ownedConnectors()->create([
            'settings' => call_user_func_array([$credentialClass, 'make'], [$settings]),
        ]), function (Connector $connector) use ($connectorType) {
            $connector->type()->associate(
                ConnectorType::firstWhere('slug', $connectorType)
            )->save();
        });

        CalculationEngine::calculateValuesInApplication($application);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-flow', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($flow) {
                expect($response->json())
                    ->flow->toBe($flow);
            });

        Event::assertDispatched(TriggeredService::class);
    })->with('lenderFlowProvider');
});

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
