<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\GetScenarioController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    Passport::actingAs($this->actor);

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

    AddApplicationPart::make($this->application)
        ->add($this->scenario->commercialScenarioEntities->first()->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();
});

describe(GetScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('returns the correct data structure', function () {
        getJson(route('api.v2.applications.forms.commercial-scenarios.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(CommercialScenarioData::class);

                expect($response->json())
                    ->id->toBe($this->scenario->id)
                    ->debtServicingBusinesses->toHaveCount(1)
                    ->hasConsolidatedGroup->toBeFalse()
                    ->entities->toHaveCount(1);
            });
    });

    it('returns whether the scenario has access to a consolidated group', function () {
        AddApplicationPart::make($this->application)
            ->add($this->business)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(CommercialScenarioData::class);

                expect($response->json())
                    ->id->toBe($this->scenario->id)
                    ->debtServicingBusinesses->toHaveCount(1)
                    ->hasConsolidatedGroup->toBeTrue()
                    ->entities->toHaveCount(1);
            });
    });
});
