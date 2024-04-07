<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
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
});

describe(CreateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        deleteJson(route('api.v2.applications.forms.commercial-scenarios.destroy', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('deletes the scenario', function () {
        deleteJson(route('api.v2.applications.forms.commercial-scenarios.destroy', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertNoContent();

        expect(CommercialScenario::count())->toBe(0);
        expect(CommercialScenarioEntity::count())->toBe(0);
        expect(Application::count())->toBeOne();
        expect(Business::count())->toBe(2);
    });
});
