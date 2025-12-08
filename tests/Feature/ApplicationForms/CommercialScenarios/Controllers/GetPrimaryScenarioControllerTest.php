<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\SetScenarioAsPrimaryAction;
use App\ApplicationForms\CommercialScenarios\Controllers\GetScenarioController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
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
    it('404s if no primary scenario', function () {
        getJson(route('api.v2.applications.forms.commercial-scenarios.primary', [
            'application' => $this->application->guid,
        ]))->assertNotFound();
    });

    it('returns primary scenario', function () {
        app(SetScenarioAsPrimaryAction::class)($this->scenario);

        getJson(route('api.v2.applications.forms.commercial-scenarios.primary', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(CommercialScenarioData::class)
                    ->and($response->json())
                    ->id->toBe($this->scenario->id)
                    ->debtServicingScorecards->toHaveCount(1)
                    ->hasConsolidatedGroup->toBeFalse()
                    ->entities->toHaveCount(1);
            });
    });
});
