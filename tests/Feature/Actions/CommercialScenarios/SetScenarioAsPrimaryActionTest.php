<?php

use App\ApplicationForms\CommercialScenarios\Actions\SetScenarioAsPrimaryAction;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('sets a scenarios as primary', function () {
    // Create an application with a loan
    $application = Application::factory()->commercialLending()->withLoan()->create();

    // Create multiple scenarios for the same application
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'name' => 'Primary Scenario',
    ]);
    // Execute the action to set the new scenario as primary
    app(SetScenarioAsPrimaryAction::class)($scenario);

    expect($scenario->is_primary)->toBeTrue()
        ->and($scenario->application->loan->refresh()->actual_required_loan_amount)->toEqual($scenario->total_amount_financed->toFloat());
});

it('only allows one primary scenario', function () {
    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create multiple scenarios for the same application
    $primaryScenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => true,
        'name' => 'Primary Scenario',
    ]);

    $newScenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
        'name' => 'New Scenario',
    ]);

    // Execute the action to set the new scenario as primary
    app(SetScenarioAsPrimaryAction::class)($newScenario);

    // Refresh the scenarios
    $primaryScenario->refresh();
    $newScenario->refresh();

    // Assert the original primary scenario is no longer primary
    expect($primaryScenario->is_primary)->toBeFalse();

    // Assert the new scenario is now primary
    expect($newScenario->is_primary)->toBeTrue();
});

it('matches lender when single lender exists', function () {
    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create a lender
    $lender = Lender::factory()->create(['name' => 'Test Lender']);

    // Create a scenario with an entity and facility
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
    ]);

    $scenario->commercialScenarioEntities->flatMap->commercialScenarioFacilities->each(fn ($f) => $f->update(['proposed_lender' => 'Test Lender']));

    // Execute the action
    app(SetScenarioAsPrimaryAction::class)($scenario);

    $application->loan->refresh();

    // Assert the lender was matched correctly
    expect($application->loan->actual_lender_id)->toEqual($lender->id);
    expect($application->loan->other_lender_name)->toBeNull();
});

it('sets other_lender_name when no matching lender exists', function () {
    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create a lender
    $lender = Lender::factory()->create(['name' => 'Test Lender']);

    // Create a scenario with an entity and facility
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
    ]);

    $scenario->commercialScenarioEntities->flatMap->commercialScenarioFacilities->each(fn ($f) => $f->update(['proposed_lender' => 'Non Existent Lender']));

    // Execute the action
    app(SetScenarioAsPrimaryAction::class)($scenario);

    $application->loan->refresh();

    // Assert the lender was matched correctly
    expect($application->loan->actual_lender_id)->toBeNull($lender->id);
    expect($application->loan->other_lender_name)->toBe('Non Existent Lender');
});

it('concatenates multiple lenders in other_lender_name', function () {
    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create a lender
    $lender = Lender::factory()->create(['name' => 'Test Lender']);

    // Create a scenario with an entity and facility
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
    ]);

    $scenario->commercialScenarioEntities->flatMap->commercialScenarioFacilities->first()->update(['proposed_lender' => 'Lender A']);
    $scenario->commercialScenarioEntities->flatMap->commercialScenarioFacilities->last()->update(['proposed_lender' => 'Lender B']);

    // Execute the action
    app(SetScenarioAsPrimaryAction::class)($scenario);

    $application->loan->refresh();

    // Assert the lender was matched correctly
    expect($application->loan->actual_lender_id)->toBeNull($lender->id);
    expect($application->loan->other_lender_name)->toBe('Lender A, Lender B');
});
