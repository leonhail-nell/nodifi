<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CreateEntityScorecard::class);
});

describe(CreateEntityScorecard::class, function () {
    it('throws an exception if the individual is not an applicant or SPV (root entity)', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        $this->action->__invoke($person);
    })->throws(RuntimeException::class, 'Person scorecards can only be created for the root nodes on the application part tree structure.');

    it('creates a financial scorecard for an applicant person', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect($person->calculators)->toHaveCount(0);

        $this->action->__invoke($person);

        expect($person->refresh()->calculators)
            ->toHaveCount(1)
            ->first()->type->toBe(CalculatorType::FinancialScorecard);

        expect($person->calculators->first()->analysis()->exists())->toBeTrue();
    });

    it('creates a financial scorecard for a person with SPV parent part', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        expect($person->calculators)->toHaveCount(0);

        $this->action->__invoke($person);

        expect($person->refresh()->calculators)
            ->toHaveCount(1)
            ->first()->type->toBe(CalculatorType::FinancialScorecard);

        expect($person->calculators->first()->analysis()->exists())->toBeTrue();
    });

    it('finds and uses existing scorecard instead of creating a duplicate', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create an existing scorecard
        $existingScorecard = $person->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $this->action->__invoke($person->fresh());

        // Should still only have one scorecard
        expect($person->refresh()->calculators)
            ->toHaveCount(1)
            ->first()->id->toBe($existingScorecard->id);

        // Should ensure analysis exists
        expect($existingScorecard->analysis()->exists())->toBeTrue();
    });

    it('creates a consolidated parent scorecard when none exists', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect($application->calculators()->financialScorecards()->get())->toHaveCount(0);

        $this->action->__invoke($person->fresh());

        $personScorecard = $person->refresh()->calculators->first();

        // Should create a consolidated parent scorecard
        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $personScorecard->id)
            ->first();

        expect($consolidatedScorecard)
            ->not->toBeNull()
            ->type->toBe(CalculatorType::FinancialScorecard);

        expect($consolidatedScorecard->aggregate_children)->toContain($personScorecard->id);
    });

    it('adds scorecard to existing consolidated parent when one exists', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        // Create first person and scorecard
        $firstPerson = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($firstPerson)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->action->__invoke($firstPerson->fresh());

        $firstScorecard = $firstPerson->calculators->first();

        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $firstScorecard->id)
            ->first();

        expect($consolidatedScorecard->aggregate_children)->toHaveCount(1);

        // Create second person
        $secondPerson = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($secondPerson)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->action->__invoke($secondPerson->fresh());

        $secondScorecard = $secondPerson->refresh()->calculators->first();

        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(2)
            ->toContain($firstScorecard->id)
            ->toContain($secondScorecard->id);
    });

    it('does not add duplicate to consolidated parent if already present', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create scorecard first time
        $this->action->__invoke($person->fresh());

        $scorecard = $person->refresh()->calculators->first();

        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $scorecard->id)
            ->first();

        expect($consolidatedScorecard->aggregate_children)->toHaveCount(1);

        // Call action again - should not duplicate
        $this->action->__invoke($person->fresh());

        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(1)
            ->toContain($scorecard->id);
    });

    it('creates a financial scorecard for a business', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect($business->calculators)->toHaveCount(0);

        $this->action->__invoke($business);

        expect($business->refresh()->calculators)
            ->toHaveCount(1)
            ->first()->type->toBe(CalculatorType::FinancialScorecard);

        expect($business->calculators->first()->analysis()->exists())->toBeTrue();
    });

    it('finds and uses existing business scorecard instead of creating a duplicate', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create an existing scorecard
        $existingScorecard = $business->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $this->action->__invoke($business->fresh());

        // Should still only have one scorecard
        expect($business->refresh()->calculators)
            ->toHaveCount(1)
            ->first()->id->toBe($existingScorecard->id);

        // Should ensure analysis exists
        expect($existingScorecard->analysis()->exists())->toBeTrue();
    });

    it('creates a consolidated parent scorecard for business when none exists', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect($application->calculators()->financialScorecards()->get())->toHaveCount(0);

        $this->action->__invoke($business->fresh());

        $businessScorecard = $business->refresh()->calculators->first();

        // Should create a consolidated parent scorecard
        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $businessScorecard->id)
            ->first();

        expect($consolidatedScorecard)
            ->not->toBeNull()
            ->type->toBe(CalculatorType::FinancialScorecard);

        expect($consolidatedScorecard->aggregate_children)->toContain($businessScorecard->id);
    });

    it('adds business scorecard to existing consolidated parent when one exists', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        // Create first business and scorecard
        $firstBusiness = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($firstBusiness)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->action->__invoke($firstBusiness->fresh());

        $firstScorecard = $firstBusiness->calculators->first();

        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $firstScorecard->id)
            ->first();

        expect($consolidatedScorecard->aggregate_children)->toHaveCount(1);

        // Create second business
        $secondBusiness = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($secondBusiness)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->action->__invoke($secondBusiness->fresh());

        $secondScorecard = $secondBusiness->refresh()->calculators->first();

        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(2)
            ->toContain($firstScorecard->id)
            ->toContain($secondScorecard->id);
    });

    it('does not add duplicate business scorecard to consolidated parent if already present', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create scorecard first time
        $this->action->__invoke($business->fresh());

        $scorecard = $business->refresh()->calculators->first();

        $consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $scorecard->id)
            ->first();

        expect($consolidatedScorecard->aggregate_children)->toHaveCount(1);

        // Call action again - should not duplicate
        $this->action->__invoke($business->fresh());

        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(1)
            ->toContain($scorecard->id);
    });
});
