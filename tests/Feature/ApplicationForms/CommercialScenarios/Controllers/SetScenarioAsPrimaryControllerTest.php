<?php

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\Lender;
use App\Nodifi\Money\Money;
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

it('validates a primary scenario with more than 1 lender set against any facilities', function () {
    $user = User::factory()->create();
    // Create an application with a loan
    $application = Application::factory()->commercialLending()->withLoan()->owned($user)->create();

    $this->actingAs($user);

    $scenario = CommercialScenario::factory()
        ->for($application)
        ->withEntity()
        ->withEntity()
        ->create();

    $scenario->commercialScenarioEntities()->first()->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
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

    $scenario->save();

    $response = $this->postJson(
        route('api.v2.applications.forms.commercial-scenarios.set-primary', [
            'application' => $application->guid,
            'commercialScenario' => $scenario->id,
        ])
    )->assertUnprocessable()
        ->assertJsonValidationErrors('primary-scenarios');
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
