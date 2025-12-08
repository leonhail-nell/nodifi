<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\CommercialLending\FacilityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CommercialScenario::class, function () {
    it('creates relationships correctly', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        expect($scenario)
            ->id->toBeString()
            ->application_id->toBeString()
            ->commercialScenarioEntities->toHaveCount(1)
            ->commercialScenarioEntities->first()->id->toBeString()
            ->commercialScenarioEntities->first()->commercial_scenario_id->toBeString()
            ->commercialScenarioEntities->first()->business_id->toBeString();
    });

    it('removes entity data when a business is deleted', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        expect($scenario)->commercialScenarioEntities->toHaveCount(1);

        CommercialScenarioEntity::first()->business()->delete();

        expect($scenario->refresh())->commercialScenarioEntities->toHaveCount(0);
    });

    it('doesnt remove a business when entity is deleted', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        $scenario->commercialScenarioEntities->first()->forceDelete();

        expect(Business::count())->toBeOne();
        expect(CommercialScenario::count())->toBeOne();
    });

    it('only shows scenarios entities for businesses in the part tree', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->withLoan()->create())
            ->withEntity()
            ->create();

        expect($scenario->commercialScenarioEntities->filter->isInPartTree())->toHaveCount(0);

        AddApplicationPart::make($application)
            ->add($scenario->commercialScenarioEntities->first()->business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        expect($scenario->refresh()->commercialScenarioEntities->filter->isInPartTree())->toHaveCount(1);
    });

    it('can find all sources of additional funds', function () {
        /** @var CommercialScenario $scenario */
        $scenario = CommercialScenario::factory()
            ->for(Application::factory())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();

        $entity->commercialScenarioFacilities->add(CommercialScenarioFacility::factory()->create([
            'key' => 'F3',
            'commercial_scenario_entity_id' => $entity->id,
            'type' => FacilityType::Existing,
        ]));

        expect($scenario->sources_of_additional_funds->pluck('key')->toArray())
            ->toEqual(['F1', 'F2']);
    });

    it('can add all funds from facilities with additional funds', function () {
        /** @var CommercialScenario $scenario */
        $scenario = CommercialScenario::factory()
            ->for(Application::factory())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();

        $entity->commercialScenarioFacilities->add(CommercialScenarioFacility::factory()->create([
            'key' => 'F3',
            'commercial_scenario_entity_id' => $entity->id,
            'type' => FacilityType::Existing,
        ]));

        expect($scenario->total_additional_funds->toFloat())->toBe(1_000_000.0);
    });

    it('can add amounts from entities including total facilities', function () {
        /** @var CommercialScenario $scenario */
        $scenario = CommercialScenario::factory()
            ->for(Application::factory())
            ->withEntity()
            ->withEntity()
            ->withEntity()
            ->create();

        $entity1 = $scenario->commercialScenarioEntities[0];
        $entity2 = $scenario->commercialScenarioEntities[1];
        $entity3 = $scenario->commercialScenarioEntities[2];

        $entity1->commercialScenarioFacilities->add(CommercialScenarioFacility::factory()->create([
            'commercial_scenario_entity_id' => $entity1->id,
            'key' => 'F3',
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_amount_financed' => Money::make(500000),
            'existing_manual_monthly_repayment' => Money::make(600000),
        ]));

        $entity2->commercialScenarioFacilities->add(CommercialScenarioFacility::factory()->create([
            'commercial_scenario_entity_id' => $entity2->id,
            'key' => 'F3',
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_amount_financed' => Money::make(600000),
            'existing_manual_monthly_repayment' => Money::make(600000),
        ]));

        $entity3->commercialScenarioFacilities->add(CommercialScenarioFacility::factory()->create([
            'commercial_scenario_entity_id' => $entity3->id,
            'key' => 'F3',
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_amount_financed' => Money::make(700000),
            'existing_manual_monthly_repayment' => Money::make(300000),
        ]));

        expect($scenario->totalExistingAmountFinanced->toFloat())->toBe(1_800_000.0);
        expect($scenario->totalProposedAmountFinanced->toFloat())->toBe(3_000_000.0);
        expect($scenario->totalProposedMonthlyRepayment->toFloat())->toBe(3_600_000.0);
        expect($scenario->totalFacilityCount)->toBe(9);
    });

    it('retrieves the scorecards from attach business and people entities', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory())
            ->create();

        $person = Person::factory()
            ->has(Calculator::factory()->for($application)->financialScorecard())
            ->for($application)
            ->create();

        $personNoScorecard = Person::factory()
            ->for($application)
            ->create();

        $business = Business::factory()
            ->has(Calculator::factory()->for($application)->financialScorecard())
            ->for($application)
            ->create();

        $scenario->people()->sync([$person->id, $personNoScorecard->id]);
        $scenario->businesses()->attach($business->id);

        expect($scenario->debt_servicing_financial_scorecards->count())
            ->toBe(2)
            ->and($scenario->debt_servicing_financial_scorecards->pluck('id')->toArray())
            ->toEqual([
                $person->financialScorecard()->id,
                $business->financialScorecard()->id,
            ]);
    });

    it('handles when no scorecards are present on attached entities', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory())
            ->create();

        $person = Person::factory()
            ->for($application)
            ->create();

        $business = Business::factory()
            ->for($application)
            ->create();

        $scenario->people()->sync([$person->id]);
        $scenario->businesses()->attach($business->id);

        expect($scenario->debt_servicing_financial_scorecards->count())->toBe(0);
    });

    it('handles when no businesses or people scorecards are present', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory())
            ->create();

        expect($scenario->debt_servicing_financial_scorecards->count())->toBe(0);
    });
});
