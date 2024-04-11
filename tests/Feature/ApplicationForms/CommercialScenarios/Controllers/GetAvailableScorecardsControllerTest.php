<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\GetAvailableScorecardsController;
use App\Calculators\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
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

    $this->business = Business::factory()
        ->for($this->application)
        ->create();

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->hasAttached($this->business)
        ->withEntity()
        ->withEntity()
        ->create();

    AddApplicationPart::make($this->application)
        ->add($this->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $this->calculator = Calculator::factory()
        ->for($this->application)
        ->for($this->business)
        ->create([
            'type' => CalculatorType::FinancialScorecard,
        ]);
});

describe(GetAvailableScorecardsController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-scorecards', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('lists businesses/scorecards that can be attached to an entity', function () {
        // No scorecard.
        Business::factory()
            ->for($this->application)
            ->create();

        // Not in role tree.
        $this->calculator = Calculator::factory()
            ->for($this->application)
            ->for(Business::factory()
                ->for($this->application)
                ->create())
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        // Already attached to another scenario.
        CommercialScenario::factory()
            ->for($this->application)
            ->hasAttached($attachedBusiness = Business::factory()
                ->for($this->application)
                ->create());
        Calculator::factory()
            ->for($this->application)
            ->for($attachedBusiness)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);
        AddApplicationPart::make($this->application)
            ->add($attachedBusiness)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-scorecards', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->toHaveCount(1)
                    ->{0}->id->toBe($this->business->id);
            });
    });
});
