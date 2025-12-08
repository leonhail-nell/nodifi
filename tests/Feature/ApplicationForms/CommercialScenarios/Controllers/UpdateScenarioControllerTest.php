<?php

declare(strict_types=1);

use App\ApplicationForms\CommercialScenarios\Controllers\UpdateScenarioController;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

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

describe(UpdateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )->assertForbidden();
    });

    it('edits a scenario', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'name' => 'Super Scenario',
                'description' => 'This is a super scenario that is very good.',
                'securityComments' => 'Lorem 1',
                'proposedCreditConditions' => 'Lorem 2',
                'proposedPricing' => 'Lorem 3',
                'recommendations' => 'Lorem 4',
                'debtServicingMethod' => DebtServicingMethod::ConsolidatedGroup,
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->scenario->id)
                    ->name->toBe('Super Scenario')
                    ->description->toBe('This is a super scenario that is very good.')
                    ->securityComments->toBe('Lorem 1')
                    ->proposedCreditConditions->toBe('Lorem 2')
                    ->proposedPricing->toBe('Lorem 3')
                    ->recommendations->toBe('Lorem 4')
                    ->debtServicingMethod->toBe(DebtServicingMethod::ConsolidatedGroup->value);
            });

        expect($this->scenario->refresh())
            ->name->toBe('Super Scenario')
            ->description->toBe('This is a super scenario that is very good.')
            ->security_comments->toBe('Lorem 1')
            ->proposed_credit_conditions->toBe('Lorem 2')
            ->proposed_pricing->toBe('Lorem 3')
            ->recommendations->toBe('Lorem 4')
            ->debt_servicing_method->toBe(DebtServicingMethod::ConsolidatedGroup);
    });

    it('validates a primary scenario with more than 1 lender set against any facilities', function () {
        $this->scenario->is_primary = true;
        $this->scenario->commercialScenarioEntities()->first()->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F1',
            'type' => FacilityType::New,
            'use_of_funds' => '',

            'existing_product' => Product::Overdraft,
            'proposed_lender' => 'ANZ',
            'existing_lender' => 'ANZ',
            'proposed_amount_financed' => Money::make(300000),
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_monthly_repayment' => Money::make(400000),
        ]));
        $this->scenario->save();

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'name' => 'Super Scenario',
                'description' => 'This is a super scenario that is very good.',
                'securityComments' => 'Lorem 1',
                'proposedCreditConditions' => 'Lorem 2',
                'proposedPricing' => 'Lorem 3',
                'recommendations' => 'Lorem 4',
                'debtServicingMethod' => DebtServicingMethod::ConsolidatedGroup,
            ])->assertUnprocessable()
            ->assertJsonValidationErrors('primary-scenarios');
    });

    it('partial edits a scenario', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'securityComments' => 'Lorem 1',
                'proposedCreditConditions' => 'Lorem 2',
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->scenario->id)
                    ->securityComments->toBe('Lorem 1')
                    ->proposedCreditConditions->toBe('Lorem 2');
            });
    });

    it('defaults everything to empty strings', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'name' => null,
                'description' => null,
                'securityComments' => null,
                'proposedCreditConditions' => null,
                'proposedPricing' => null,
                'recommendations' => null,
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->scenario->id)
                    ->name->toBe('Scenario')
                    ->description->toBe('')
                    ->securityComments->toBe('')
                    ->proposedCreditConditions->toBe('')
                    ->proposedPricing->toBe('')
                    ->recommendations->toBe('');
            });

        expect($this->scenario->refresh())
            ->name->toBe('')
            ->description->toBe('')
            ->security_comments->toBe('')
            ->proposed_credit_conditions->toBe('')
            ->proposed_pricing->toBe('')
            ->recommendations->toBe('');
    });

    it('fails if it receives bad data', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'name' => 123,
                'description' => 'Lorem ipsum dolor sit amet,',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'name',
            );
    });

    it('syncs different scorecard entities to the scenario', function () {
        $business = Business::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();
        $person = Person::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingScorecards' => [
                    $scorecard1 = $business->financialScorecard()->id,
                    $scorecard2 = $person->financialScorecard()->id,
                ],
            ]
        )
            ->assertOk();

        // Updates without the payload should leave the businesses alone.
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertOk();

        expect($this->scenario->refresh())
            ->businesses->toHaveCount(1)
            ->people->toHaveCount(1)
            ->businesses->first()->financialScorecard()->id->toBe($scorecard1)
            ->people->first()->financialScorecard()->id->toBe($scorecard2);
    });

    it('syncs multiple scorecard business entities to the scenario', function () {
        $business = Business::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();

        $business2 = Business::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingScorecards' => [
                    $scorecard1 = $business->financialScorecard()->id,
                    $scorecard2 = $business2->financialScorecard()->id,
                ],
            ]
        )
            ->assertOk();

        // Updates without the payload should leave the businesses alone.
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertOk();

        expect($this->scenario->refresh())
            ->businesses->toHaveCount(2)
            ->people->toHaveCount(0)
            ->businesses->first()->financialScorecard()->id->toBe($scorecard1)
            ->businesses->last()->financialScorecard()->id->toBe($scorecard2);
    });

    it('syncs multiple scorecard person entities to the scenario', function () {
        $person = Person::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();

        $person2 = Person::factory()
            ->has(Calculator::factory()->for($this->application)->financialScorecard())
            ->for($this->application)
            ->create();

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingScorecards' => [
                    $scorecard1 = $person->financialScorecard()->id,
                    $scorecard2 = $person2->financialScorecard()->id,
                ],
            ]
        )
            ->assertOk();

        // Updates without the payload should leave the businesses alone.
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertOk();

        expect($this->scenario->refresh())
            ->businesses->toHaveCount(0)
            ->people->toHaveCount(2)
            ->people->first()->financialScorecard()->id->toBe($scorecard1)
            ->people->last()->financialScorecard()->id->toBe($scorecard2);
    });

    it('removes scorecards', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingScorecards' => null,
            ]
        )
            ->assertOk();

        expect($this->scenario->refresh())
            ->people->toHaveCount(0)
            ->businesses->toHaveCount(0);
    });
});
