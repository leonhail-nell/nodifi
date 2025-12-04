<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\FinancialScorecards\Actions\RemoveEntityScorecard;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators', 'FinancialScorecards');

beforeEach(function () {
    $this->action = app(RemoveEntityScorecard::class);
});

describe(RemoveEntityScorecard::class, function () {
    it('returns early when person has no financial scorecard', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        expect($person->calculators()->financialScorecards()->first())->toBeNull();

        $this->action->__invoke($person);

        // Should not throw any exceptions and person still has no scorecard
        expect($person->refresh()->calculators()->financialScorecards()->first())->toBeNull();
    });

    it('removes person scorecard from consolidated parent aggregate_children', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        // Create a financial scorecard for the person
        $personScorecard = $person->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        // Create a consolidated parent scorecard
        $consolidatedScorecard = $application->calculators()->create([
            'type' => CalculatorType::FinancialScorecard,
            'aggregate_children' => [$personScorecard->id],
        ]);

        expect($consolidatedScorecard->aggregate_children)->toContain($personScorecard->id);

        $this->action->__invoke($person->refresh());

        // Consolidated scorecard should have the person scorecard ID removed from aggregate_children
        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->not->toContain($personScorecard->id)
            ->toBeArray();

        // Event should be dispatched
        Event::assertDispatched(ApplicationCalculatorWasUpdated::class, function ($event) use ($consolidatedScorecard) {
            return $event->calculator->id === $consolidatedScorecard->id;
        });
    });

    it('removes person scorecard from consolidated parent with multiple children', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        // Create two people with scorecards
        $firstPerson = $application->people()->save(
            Person::factory()->create()
        );

        $secondPerson = $application->people()->save(
            Person::factory()->create()
        );

        $firstScorecard = $firstPerson->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $secondScorecard = $secondPerson->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        // Create consolidated parent with both scorecards
        $consolidatedScorecard = $application->calculators()->create([
            'type' => CalculatorType::FinancialScorecard,
            'aggregate_children' => [$firstScorecard->id, $secondScorecard->id],
        ]);

        expect($consolidatedScorecard->aggregate_children)
            ->toHaveCount(2)
            ->toContain($firstScorecard->id)
            ->toContain($secondScorecard->id);

        // Remove first person's scorecard
        $this->action->__invoke($firstPerson->refresh());

        // Consolidated scorecard should only have second scorecard
        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(1)
            ->toContain($secondScorecard->id)
            ->not->toContain($firstScorecard->id);

        Event::assertDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('does not update consolidated scorecard when person scorecard has no parent', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        // Create a financial scorecard with no parent
        $scorecard = $person->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $this->action->__invoke($person->refresh());

        // Event should not be dispatched since there's no consolidated parent
        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('returns early when business has no financial scorecard', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        expect($business->calculators()->financialScorecards()->first())->toBeNull();

        $this->action->__invoke($business);

        // Should not throw any exceptions and business still has no scorecard
        expect($business->refresh()->calculators()->financialScorecards()->first())->toBeNull();
    });

    it('does not delete scorecard but removes from consolidated parent', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        // Create a financial scorecard for the business
        $businessScorecard = $business->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        // Create a consolidated parent scorecard
        $consolidatedScorecard = $application->calculators()->create([
            'type' => CalculatorType::FinancialScorecard,
            'aggregate_children' => [$businessScorecard->id],
        ]);

        expect($consolidatedScorecard->aggregate_children)->toContain($businessScorecard->id);

        $this->action->__invoke($business->refresh());

        // Business scorecard should NOT be deleted
        expect(Calculator::find($businessScorecard->id))->not->toBeNull();

        // Consolidated scorecard should have the business scorecard ID removed from aggregate_children
        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->not->toContain($businessScorecard->id)
            ->toBeArray()
            ->toBeEmpty();

        // Event should be dispatched
        Event::assertDispatched(ApplicationCalculatorWasUpdated::class, function ($event) use ($consolidatedScorecard) {
            return $event->calculator->id === $consolidatedScorecard->id;
        });
    });

    it('removes business scorecard from consolidated parent with multiple children', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        // Create two businesses with scorecards
        $firstBusiness = $application->businesses()->save(
            Business::factory()->create()
        );

        $secondBusiness = $application->businesses()->save(
            Business::factory()->create()
        );

        $firstScorecard = $firstBusiness->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $secondScorecard = $secondBusiness->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        // Create consolidated parent with both scorecards
        $consolidatedScorecard = $application->calculators()->create([
            'type' => CalculatorType::FinancialScorecard,
            'aggregate_children' => [$firstScorecard->id, $secondScorecard->id],
        ]);

        expect($consolidatedScorecard->aggregate_children)
            ->toHaveCount(2)
            ->toContain($firstScorecard->id)
            ->toContain($secondScorecard->id);

        // Remove first business from consolidated
        $this->action->__invoke($firstBusiness->refresh());

        // First scorecard should NOT be deleted
        expect(Calculator::find($firstScorecard->id))->not->toBeNull();

        // Consolidated scorecard should only have second scorecard
        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(1)
            ->toContain($secondScorecard->id)
            ->not->toContain($firstScorecard->id);

        Event::assertDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('does not update consolidated scorecard when business scorecard has no parent', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        // Create a financial scorecard with no parent
        $scorecard = $business->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $this->action->__invoke($business->refresh());

        // Scorecard should NOT be deleted
        expect(Calculator::find($scorecard->id))->not->toBeNull();

        // Event should not be dispatched since there's no consolidated parent
        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('removes business scorecard while keeping person scorecard in mixed consolidated parent', function () {
        Event::fake([ApplicationCalculatorWasUpdated::class]);

        $application = Application::factory()->withLoan()->commercialLending()->create();

        $business = $application->businesses()->save(
            Business::factory()->create()
        );

        $person = $application->people()->save(
            Person::factory()->create()
        );

        $businessScorecard = $business->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        $personScorecard = $person->calculators()->create([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        // Create consolidated parent with both business and person scorecards
        $consolidatedScorecard = $application->calculators()->create([
            'type' => CalculatorType::FinancialScorecard,
            'aggregate_children' => [$businessScorecard->id, $personScorecard->id],
        ]);

        expect($consolidatedScorecard->aggregate_children)
            ->toHaveCount(2)
            ->toContain($businessScorecard->id)
            ->toContain($personScorecard->id);

        // Remove business from consolidated
        $this->action->__invoke($business->refresh());

        // Business scorecard should NOT be deleted
        expect(Calculator::find($businessScorecard->id))->not->toBeNull();

        // Person scorecard should still exist
        expect(Calculator::find($personScorecard->id))->not->toBeNull();

        // Consolidated scorecard should only have person scorecard
        expect($consolidatedScorecard->refresh()->aggregate_children)
            ->toHaveCount(1)
            ->toContain($personScorecard->id)
            ->not->toContain($businessScorecard->id);

        Event::assertDispatched(ApplicationCalculatorWasUpdated::class);
    });
});
