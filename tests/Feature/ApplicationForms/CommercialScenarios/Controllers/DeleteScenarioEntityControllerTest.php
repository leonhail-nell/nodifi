<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\DeleteScenarioEntityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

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

describe(DeleteScenarioEntityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        deleteJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.destroy', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))->assertForbidden();
    });

    it('deletes the scenario enitity', function () {
        deleteJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.destroy', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))->assertNoContent();

        expect(CommercialScenario::count())->toBe(1);
        expect(CommercialScenarioEntity::count())->toBe(1);
        expect(CommercialScenarioSecurity::count())->toBe(4);
        expect(CommercialScenarioFacility::count())->toBe(2);
        expect(Application::count())->toBeOne();
        expect(Business::count())->toBe(2);
        expect($this->scenario->refresh()->commercialScenarioSecurities->pluck('key')->all())->toBe([
            '',
            '',
            'S1',
            'S2',
        ]);
    });
});
