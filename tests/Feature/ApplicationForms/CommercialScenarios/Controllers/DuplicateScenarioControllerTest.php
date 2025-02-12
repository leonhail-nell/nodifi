<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\DuplicateScenarioController;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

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

describe(DuplicateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        postJson(route('api.v2.applications.forms.commercial-scenarios.duplicate', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('duplicates a scenario', function () {
        postJson(route('api.v2.applications.forms.commercial-scenarios.duplicate', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())->id->not->toBe($this->scenario->id);

                expect(CommercialScenario::count())->toBe(2);

                // Scenario is the same.
                expect($newScenario = CommercialScenario::find($response->json('id')))
                    ->id->not->toBe($this->scenario->id)
                    ->commercialScenarioEntities->toHaveCount(2)
                    ->name->toBe($this->scenario->name.' (copy)')
                    ->description->toBe($this->scenario->description)
                    ->security_comments->toBe($this->scenario->security_comments)
                    ->proposed_credit_conditions->toBe($this->scenario->proposed_credit_conditions)
                    ->proposed_pricing->toBe($this->scenario->proposed_pricing)
                    ->recommendations->toBe($this->scenario->recommendations);

                // Correct amount of entities.
                expect($newScenario->commercialScenarioEntities)->toHaveCount($this->scenario->commercialScenarioEntities->count());
                expect($newScenario->commercialScenarioSecurities)->toHaveCount($this->scenario->commercialScenarioSecurities->count());

                // Correct amount of facilities ans securities.
                $newEntity = $newScenario->commercialScenarioEntities->first();
                $oldEntity = $this->scenario->commercialScenarioEntities->first();
                expect($newEntity->commercialScenarioFacilities)->toHaveCount($oldEntity->commercialScenarioFacilities->count());
                expect($newEntity->id)->id->not->toBe($newEntity->id);

                // First facility is the same.
                $oldFacility = $this->scenario->commercialScenarioEntities->first()->commercialScenarioFacilities->first();
                $newFacility = $newScenario->commercialScenarioEntities->first()->commercialScenarioFacilities->first();
                expect($newFacility->refresh())
                    ->id->not->toBe($oldFacility->id)
                    ->type->toBe($oldFacility->type)
                    ->existing_lender->toBe($oldFacility->existing_lender)
                    ->existing_product->toBe($oldFacility->existing_product)
                    ->existing_amount_financed->toFloat()->toBe($oldFacility->existing_amount_financed->toFloat())
                    ->existing_term->toBe($oldFacility->existing_term)
                    ->existing_repayment_type->toBe($oldFacility->existing_repayment_type)
                    ->existing_interest_rate->toBe($oldFacility->existing_interest_rate)
                    ->existing_interest_rate_buffer->toBe($oldFacility->existing_interest_rate_buffer)
                    ->existing_loan_reference->toBe($oldFacility->existing_loan_reference)
                    ->existing_has_manual_repayments_calculation->toBe($oldFacility->existing_has_manual_repayments_calculation)
                    ->existing_manual_monthly_repayment->toFloat()->toBe($oldFacility->existing_manual_monthly_repayment->toFloat())
                    ->existing_manual_annual_repayment->toFloat()->toBe($oldFacility->existing_manual_annual_repayment->toFloat())
                    ->existing_manual_buffered_monthly_repayment->toFloat()->toBe($oldFacility->existing_manual_buffered_monthly_repayment->toFloat())
                    ->existing_manual_buffered_annual_repayment->toFloat()->toBe($oldFacility->existing_manual_buffered_annual_repayment->toFloat())
                    ->proposed_lender->toBe($oldFacility->proposed_lender)
                    ->proposed_product->toBe($oldFacility->proposed_product)
                    ->proposed_amount_financed->toFloat()->toBe($oldFacility->proposed_amount_financed->toFloat())
                    ->proposed_term->toBe($oldFacility->proposed_term)
                    ->proposed_repayment_type->toBe($oldFacility->proposed_repayment_type)
                    ->proposed_interest_rate->toBe($oldFacility->proposed_interest_rate)
                    ->proposed_interest_rate_buffer->toBe($oldFacility->proposed_interest_rate_buffer)
                    ->proposed_has_manual_repayments_calculation->toBe($oldFacility->proposed_has_manual_repayments_calculation)
                    ->proposed_manual_monthly_repayment->toFloat()->toBe($oldFacility->proposed_manual_monthly_repayment->toFloat())
                    ->proposed_manual_annual_repayment->toFloat()->toBe($oldFacility->proposed_manual_annual_repayment->toFloat())
                    ->proposed_manual_buffered_monthly_repayment->toFloat()->toBe($oldFacility->proposed_manual_buffered_monthly_repayment->toFloat())
                    ->proposed_manual_buffered_annual_repayment->toFloat()->toBe($oldFacility->proposed_manual_buffered_annual_repayment->toFloat());

                // First security is the same.
                $oldSecurity = $this->scenario->commercialScenarioSecurities->first();
                $newSecurity = $newScenario->commercialScenarioSecurities->first();
                expect($newSecurity)
                    ->id->not->toBe($oldSecurity->id)
                    ->business_id->toBe($oldSecurity->business_id)
                    ->person_id->toBe($oldSecurity->person_id)
                    ->key->toBe($oldSecurity->key)
                    ->description->toBe($oldSecurity->description)
                    ->comments->toBe($oldSecurity->comments);
            });
    });
});
