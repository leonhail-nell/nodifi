<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\SubmitToLenderController;
use App\Events\Services\TriggeredService;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\CalculationEngine;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(SubmitToLenderController::class, function () {
    it('authorises the endpoint', function () {
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        setupLenderConnectCredentials($application);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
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

        setupLenderConnectCredentials($application);

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
    });

    it('triggers the lender submission service for supported lenders', function () {
        Event::fake(TriggeredService::class);

        $application = Application::factory()->targetLender()->consumerIndividual()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        setupLenderConnectCredentials($application);

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
            'application' => $application->guid,
        ]))
            ->assertCreated();

        Event::assertDispatched(TriggeredService::class);
    });
});

function setupLenderConnectCredentials(Application $application): void
{
    $application->loan->update([
        'loan_type' => 'Unsecured',
        'selected_lender_quote_algorithm_slug' => 'api-personal-now-finance',
    ]);

    tap($application->owner->ownedConnectors()->create([
        'settings' => call_user_func_array([NowFinance::class, 'make'], [['token-key' => 'connector token key']]),
    ]), function (Connector $connector) {
        $connector->type()->associate(
            ConnectorType::firstWhere('slug', 'api-personal-now-finance')
        )->save();
    });

    CalculationEngine::calculateValuesInApplication($application);
}
