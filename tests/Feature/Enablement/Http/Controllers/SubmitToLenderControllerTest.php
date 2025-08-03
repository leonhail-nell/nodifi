<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\SubmitToLenderController;
use App\Events\Services\TriggeredService;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderSubmission;
use App\Nodifi\CalculationEngine;
use Database\Seeders\Scenarios;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(class_basename(SubmitToLenderController::class), function () {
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

    it("submits with the owner's credentials when the application is submitted by the owner", function () {
        Event::fake(TriggeredService::class);

        Saloon::fake([
            SubmitApplicationRequest::class => MockResponse::fixture('westpac-secured-submission'),
        ]);

        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);

        $actor = $this->resolveActor('user');

        $connector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $application
            ->owner()
            ->associate($actor)
            ->save();

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
            'application' => $application->guid,
        ]))->assertCreated();

        Event::assertDispatched(TriggeredService::class);

        expect(LenderSubmission::first())
            ->connector_id->toBe($connector->id)
            ->submitted_by->id->toBe($actor->id);
    });

    it("submits with request user's credentials when the application is submitted on behalf of the owner", function () {
        Event::fake(TriggeredService::class);

        Saloon::fake([
            SubmitApplicationRequest::class => MockResponse::fixture('westpac-secured-submission'),
        ]);

        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);

        $user = $this->resolveActor('user');

        $supportUser = $this->resolveActor('group_app_manager');

        $userConnector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $supportUserConnector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $supportUser->id,
            ]);

        $application
            ->owner()
            ->associate($user)
            ->save();

        $application
            ->group()
            ->associate($user->defaultGroup)
            ->save();

        Passport::actingAs($supportUser);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
            'application' => $application->guid,
        ]))->assertCreated();

        Event::assertDispatched(TriggeredService::class);

        expect(LenderSubmission::first())
            ->connector_id->toBe($supportUserConnector->id)
            ->submitted_by->id->toBe($supportUser->id);
    });

    it("submits with owner's credentials when the support user has no credentials", function () {
        Event::fake(TriggeredService::class);

        Saloon::fake([
            SubmitApplicationRequest::class => MockResponse::fixture('westpac-secured-submission'),
        ]);

        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);

        $user = $this->resolveActor('user');

        $supportUser = $this->resolveActor('group_app_manager');

        $userConnector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $application
            ->owner()
            ->associate($user)
            ->save();

        $application
            ->group()
            ->associate($user->defaultGroup)
            ->save();

        Passport::actingAs($supportUser);

        postJson(route('api.v2.applications.enablement.submit-to-lender', [
            'application' => $application->guid,
        ]))->assertCreated();

        Event::assertDispatched(TriggeredService::class);

        expect(LenderSubmission::first())
            ->connector_id->toBe($userConnector->id)
            ->submitted_by->id->toBe($supportUser->id);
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
