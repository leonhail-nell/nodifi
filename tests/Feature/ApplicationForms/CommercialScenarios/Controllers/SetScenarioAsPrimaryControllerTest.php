<?php

use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\Lender;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can set a scenario as primary via api', function () {
    $user = User::factory()->create();
    // Create an application with a loan
    $application = Application::factory()->commercialLending()->withLoan()->owned($user)->create();

    $this->actingAs($user);

    // Create a scenario for the application
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'name' => 'Test Scenario',
        'is_primary' => false,
    ]);

    // Call the API endpoint to set the scenario as primary using route helper
    $response = $this->postJson(
        route('api.v2.applications.forms.commercial-scenarios.set-primary', [
            'application' => $application->guid,
            'commercialScenario' => $scenario->id,
        ])
    );

    // Assert the response is successful and has the expected structure
    $response->assertSuccessful()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')
            ->where('name', 'Test Scenario')
            ->where('isPrimary', true)
            ->etc()
        );

    // Refresh the scenario and loan from the database
    $scenario->refresh();
    $application->loan->refresh();

    // Assert the scenario is now primary and the loan has been updated
    expect($scenario->is_primary)->toBeTrue()
        ->and($application->loan->actual_required_loan_amount)
        ->toEqual($scenario->total_amount_financed->toFloat());
});

it('updates the loan with lender information when setting a scenario as primary', function () {
    Passport::actingAs($this->resolveActor('admin'));

    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create a lender
    $lender = Lender::factory()->create(['name' => 'Test Lender']);

    // Create a scenario with an entity and facility
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
    ]);

    // Update the facility with a specific lender
    $scenario->commercialScenarioEntities->flatMap->commercialScenarioFacilities
        ->each(fn ($f) => $f->update(['proposed_lender' => 'Test Lender']));

    // Call the API endpoint to set the scenario as primary using route helper
    $response = $this->postJson(
        route('api.v2.applications.forms.commercial-scenarios.set-primary', [
            'application' => $application->guid,
            'commercialScenario' => $scenario->id,
        ])
    )->assertSuccessful();

    // Refresh the loan from the database
    $application->loan->refresh();

    // Assert the loan's lender information has been updated correctly
    expect($application->loan->actual_lender_id)->toEqual($lender->id)
        ->and($application->loan->other_lender_name)->toBeNull();
});

it('handles multiple lenders when setting a scenario as primary', function () {
    Passport::actingAs($this->resolveActor('admin'));

    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create a scenario with an entity and multiple facilities
    $scenario = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'is_primary' => false,
    ]);

    // Create additional facility for the entity
    $entity = $scenario->commercialScenarioEntities->first();
    $facilities = $entity->commercialScenarioFacilities;

    // Update the facilities with different lenders
    $facilities->first()->update(['proposed_lender' => 'Lender A']);
    $facilities->last()->update(['proposed_lender' => 'Lender B']);

    // Call the API endpoint to set the scenario as primary using route helper
    $this->postJson(
        route('api.v2.applications.forms.commercial-scenarios.set-primary', [
            'application' => $application->guid,
            'commercialScenario' => $scenario->id,
        ])
    )->assertSuccessful();

    // Refresh the loan from the database
    $application->loan->refresh();

    // Assert the loan's lender information has been updated correctly
    expect($application->loan->actual_lender_id)->toBeNull()
        ->and($application->loan->other_lender_name)->toBe('Lender A, Lender B');
});

it('ensures only one scenario can be primary at a time', function () {
    Passport::actingAs($this->resolveActor('admin'));

    // Create an application with a loan
    $application = Application::factory()->withLoan()->create();

    // Create two scenarios for the application
    $scenario1 = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'name' => 'First Scenario',
        'is_primary' => true,
    ]);

    $scenario2 = CommercialScenario::factory()->withEntity()->create([
        'application_id' => $application->id,
        'name' => 'Second Scenario',
        'is_primary' => false,
    ]);

    // Call the API endpoint to set the second scenario as primary using route helper
    $response = $this->postJson(
        route('api.v2.applications.forms.commercial-scenarios.set-primary', [
            'application' => $application->guid,
            'commercialScenario' => $scenario2->id,
        ])
    )->assertSuccessful();

    // Refresh both scenarios from the database
    $scenario1->refresh();
    $scenario2->refresh();

    // Assert only the second scenario is primary
    expect($scenario1->is_primary)->toBeFalse()
        ->and($scenario2->is_primary)->toBeTrue();
});
