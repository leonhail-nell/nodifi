<?php

declare(strict_types=1);

use App\Enums\CommercialLending\FacilityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('calculates the existing amount financed', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'existing_amount_financed' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_amount_financed' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'existing_amount_financed' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_amount_financed' => 20000,
        ])
        ->create();

    expect($entity->existing_amount_financed->toFloat())->toBe(23000.0);
});

it('calculates existing monthly repayments', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_monthly_repayment' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_monthly_repayment' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_monthly_repayment' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_monthly_repayment' => 20000,
        ])
        ->create();

    expect($entity->existing_monthly_repayment->toFloat())->toBe(23000.0);
});

it('calculates existing buffered monthly repayments', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_buffered_monthly_repayment' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_buffered_monthly_repayment' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_buffered_monthly_repayment' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_buffered_monthly_repayment' => 20000,
        ])
        ->create();

    expect($entity->existing_buffered_monthly_repayment->toFloat())->toBe(23000.0);
});

it('calculates the proposed amount financed', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'proposed_amount_financed' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'proposed_amount_financed' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'proposed_amount_financed' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'proposed_amount_financed' => 20000,
        ])
        ->create();

    expect($entity->proposed_amount_financed->toFloat())->toBe(31000.0);
});

it('calculates proposed monthly repayments', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_monthly_repayment' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_monthly_repayment' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_monthly_repayment' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_monthly_repayment' => 20000,
        ])
        ->create();

    expect($entity->proposed_monthly_repayment->toFloat())->toBe(31000.0);
});

it('calculates proposed buffered monthly repayments', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 20000,
        ])
        ->create();

    expect($entity->proposed_buffered_monthly_repayment->toFloat())->toBe(31000.0);
});

it('calculates total facilities', function () {
    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory())
        )
        ->withFacility([
            'type' => FacilityType::Existing,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 1000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBePaidOut,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 2000,
        ])
        ->withFacility([
            'type' => FacilityType::New,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 10000,
        ])
        ->withFacility([
            'type' => FacilityType::ExistingToBeUpdated,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_buffered_monthly_repayment' => 20000,
        ])
        ->create();

    expect($entity->total_facilities)->toBe(4);
});
