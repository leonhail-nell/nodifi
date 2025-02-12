<?php

declare(strict_types=1);

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CommercialScenarioFacility::class, function () {
    it('calculates the additional funds for facilities', function (FacilityType $type, string $key, float $expected) {
        $entity = CommercialScenarioEntity::factory()
            ->for(Business::factory())
            ->for(CommercialScenario::factory()
                ->for(Application::factory())
            )
            ->withFacility([
                'type' => $type,
                "{$key}_amount_financed" => 1_000_000,
                "{$key}_term" => 60,
                "{$key}_repayment_type" => RepaymentType::PrincipalAndInterest,
                "{$key}_interest_rate" => 5.0,
                "{$key}_interest_rate_buffer" => 1.5,
            ])->create();

        $facility = $entity->commercialScenarioFacilities->first();

        expect($facility->additional_funds->toFloat())
            ->toBe($expected);
    })->with([
        [FacilityType::New, 'proposed', 1_000_000.0],
        [FacilityType::Existing, 'existing', 0.0],
        [FacilityType::ExistingToBePaidOut, 'existing', 0.0],
    ]);

    it('calculates the additional funds for replacement facilities', function () {
        $entity = CommercialScenarioEntity::factory()
            ->for(Business::factory())
            ->for(CommercialScenario::factory()
                ->for(Application::factory())
            )
            ->withFacility([
                'type' => FacilityType::ExistingToBeUpdated,
                'existing_amount_financed' => 1_000_000,
                'existing_term' => 60,
                'existing_repayment_type' => RepaymentType::PrincipalAndInterest,
                'existing_interest_rate' => 5.0,
                'existing_interest_rate_buffer' => 1.5,
                'proposed_amount_financed' => 2_000_000,
                'proposed_term' => 60,
                'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
                'proposed_interest_rate' => 5.0,
                'proposed_interest_rate_buffer' => 1.5,
            ])->create();

        $facility = $entity->commercialScenarioFacilities->first();

        expect($facility->additional_funds->toFloat())
            ->toBe(1_000_000.0);
    });

    it('floors the additional funds to zero if the facility is decreasing', function () {
        $entity = CommercialScenarioEntity::factory()
            ->for(Business::factory())
            ->for(CommercialScenario::factory()
                ->for(Application::factory())
            )
            ->withFacility([
                'type' => FacilityType::ExistingToBeUpdated,
                'existing_amount_financed' => 1_000_000,
                'existing_term' => 60,
                'existing_repayment_type' => RepaymentType::PrincipalAndInterest,
                'existing_interest_rate' => 5.0,
                'existing_interest_rate_buffer' => 1.5,
                'proposed_amount_financed' => 800_000,
                'proposed_term' => 60,
                'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
                'proposed_interest_rate' => 5.0,
                'proposed_interest_rate_buffer' => 1.5,
            ])->create();

        $facility = $entity->commercialScenarioFacilities->first();

        expect($facility->additional_funds->isZero())->toBeTrue();
    });
});
