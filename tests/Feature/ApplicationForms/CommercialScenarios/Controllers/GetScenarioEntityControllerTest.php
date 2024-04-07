<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();

    $this->entity = $this->scenario->commercialScenarioEntities->first();
});

describe(CreateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))->assertForbidden();
    });

    it('fetches the right thing', function () {
        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->id->toBe($this->entity->id);
                expect($response)->toHaveDataStructure(CommercialScenarioEntityData::class);
            });
    });
});
