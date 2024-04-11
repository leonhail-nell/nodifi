<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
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
                    ->name->toBe('')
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
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            ]
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'name',
                'description'
            );
    });

    it('syncs businesses', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingBusinesses' => [
                    $business1 = Business::factory()->for($this->application)->create()->id,
                    $business2 = Business::factory()->for($this->application)->create()->id,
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

        expect($this->scenario->refresh()->businesses)
            ->toHaveCount(2)
            ->first()->id->toBe($business1)
            ->last()->id->toBe($business2);
    });

    it('removes businesses', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'debtServicingBusinesses' => null,
            ]
        )
            ->assertOk();

        expect($this->scenario->refresh()->businesses)
            ->toHaveCount(0);
    });
});
