<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\GetScenarioController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioSecurity;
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
            ->has(Calculator::factory()
                ->forApplication()
                ->financialScorecard()
            )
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
                    ->debtServicingScorecards->toHaveCount(1)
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
                    ->debtServicingScorecards->toHaveCount(1)
                    ->hasConsolidatedGroup->toBeTrue()
                    ->entities->toHaveCount(1);
            });
    });

    it('filters out businesses that are not in the part tree', function () {
        $business1 = $this->scenario->commercialScenarioEntities->first()->business;
        $business2 = Business::factory()->create();

        AddApplicationPart::make($this->application)
            ->add($business2)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        CommercialScenarioEntity::factory()
            ->for($this->scenario)
            ->for(Business::factory()->create())
            ->withSecuritiesAndFacilities()
            ->create();

        CommercialScenarioEntity::factory()
            ->for($this->scenario)
            ->for($business2)
            ->withSecuritiesAndFacilities()
            ->create();

        getJson(route('api.v2.applications.forms.commercial-scenarios.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->entities->{0}->borrower->id->toBe($business1->id)
                ->entities->{1}->borrower->id->toBe($business2->id)
            );
    });

    it('returns securities in order of creation', function () {
        $this->travelTo('2024-01-01');

        $scenario = CommercialScenario::factory()
            ->for($this->application = Application::factory()
                ->withLoan()
                ->create([
                    'owner_user_id' => $this->actor->id,
                ])
            )
            ->create();

        $this->travelTo('2024-01-03');

        $scenario->commercialScenarioSecurities()->save(
            $security1 = CommercialScenarioSecurity::factory()->make([
                'id' => 100,
            ]),
        );

        $this->travelTo('2024-01-02');

        $scenario->commercialScenarioSecurities()->save(
            $security2 = CommercialScenarioSecurity::factory()->make([
                'id' => 101,
            ]),
        );

        getJson(route('api.v2.applications.forms.commercial-scenarios.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $scenario->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->securities->{0}->id->toBe($security2->id)
                ->securities->{1}->id->toBe($security1->id)
            );
    });
});
