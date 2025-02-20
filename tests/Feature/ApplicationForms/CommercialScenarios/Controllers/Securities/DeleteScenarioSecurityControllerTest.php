<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Controllers\Securities\DeleteScenarioSecurityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->scenario = CommercialScenario::factory()
        ->for($this->application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->actor->id,
            ])
        )
        ->hasAttached($this->business = Business::factory()
            ->for($this->application)
            ->create())
        ->withEntity()
        ->create();

    $this->security = CommercialScenarioSecurity::factory()
        ->create([
            'commercial_scenario_id' => $this->scenario->id,
            'key' => '',
            'description' => 'some description',
            'comments' => 'some comments',
        ]);

    $this->security->businesses()->sync([$this->business->id]);
});

describe(DeleteScenarioSecurityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.destroy', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $this->security->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('soft deletes an existing security', function () {
        deleteJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.destroy', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $this->security->id,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertNoContent()
            ->tap(function () {
                expect($this->security->refresh())
                    ->deleted_at->not->toBeNull();
            });

        expect(CommercialScenarioSecurity::first()->key)->toBe('S1');
    });
});
