<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioSecurity;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns a facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.destroy', [
        'application' => $entity->commercialScenario->application->guid,
        'commercialScenario' => $entity->commercialScenario->id,
        'commercialScenarioEntity' => $entity->id,
        'commercialScenarioFacility' => $id = $entity->commercialScenarioFacilities->first()->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $id,
        ])
        ->assertJsonStructure([
            'id',
            'key',
            'type',
            'useOfFunds',
            'existingAmountFinanced',
            'existingProduct',
            'existingLender',
            'existingTerm',
            'existingRepaymentType',
            'existingInterestRate',
            'existingInterestRateBuffer',
            'existingLoanReference',
            'existingHasManualRepaymentsCalculation',
            'existingManualMonthlyRepayment',
            'existingManualAnnualRepayment',
            'existingManualBufferedRepayment',
            'existingManualBufferedAnnualRepayment',
            'proposedAmountFinanced',
            'proposedProduct',
            'proposedLender',
            'proposedTerm',
            'proposedRepaymentType',
            'proposedInterestRate',
            'proposedInterestRateBuffer',
            'proposedHasManualRepaymentsCalculation',
            'proposedManualMonthlyRepayment',
            'proposedManualAnnualRepayment',
            'proposedManualBufferedRepayment',
            'proposedManualBufferedAnnualRepayment',
            'securities',
        ]);
});

it('returns securities in order of creation', function () {
    $this->travelTo('2024-01-01');

    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->create();

    $facility = $entity->commercialScenarioFacilities->first();

    $this->travelTo('2024-01-03');

    $facility->commercialScenarioSecurities()->save(
        $security1 = CommercialScenarioSecurity::factory()->make([
            'commercial_scenario_id' => $entity->commercial_scenario_id,
            'id' => 100,
        ]),
    );

    $this->travelTo('2024-01-02');

    $facility->commercialScenarioSecurities()->save(
        $security2 = CommercialScenarioSecurity::factory()->make([
            'commercial_scenario_id' => $entity->commercial_scenario_id,
            'id' => 101,
        ]),
    );

    getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.destroy', [
        'application' => $entity->commercialScenario->application->guid,
        'commercialScenario' => $entity->commercialScenario->id,
        'commercialScenarioEntity' => $entity->id,
        'commercialScenarioFacility' => $facility->id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->securities->{0}->id->toBe($security2->id)
            ->securities->{1}->id->toBe($security1->id)
        );
});
