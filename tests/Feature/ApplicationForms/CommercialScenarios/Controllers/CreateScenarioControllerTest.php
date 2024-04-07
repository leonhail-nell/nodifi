<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioController;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(CreateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        postJson(route('api.v2.applications.forms.commercial-scenarios.store', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('creates an empty scenario', function () {
        postJson(route('api.v2.applications.forms.commercial-scenarios.store', [
            'application' => $this->application->guid,
        ]))
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json('id'))->not->toBeNull();
            });

        expect(CommercialScenario::count())->toBeOne();
    });
});
