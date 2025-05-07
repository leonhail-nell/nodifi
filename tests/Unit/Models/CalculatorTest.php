<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Calculator::class, function () {
    it('retrieves scorecards', function () {
        Calculator::factory()->times(3)->create();
        Calculator::factory()->create([
            'type' => CalculatorType::FinancialScorecard,
        ]);

        expect(Calculator::financialScorecards()->count())->toBeOne();
    });

    it('scopes to application', function () {
        Calculator::factory()->times(3)->create();
        Calculator::factory()
            ->for($application = Application::factory()->create())
            ->create();

        expect(Calculator::forApplication($application)->count())->toBeOne();
    });

    it('scopes to businesses', function () {
        Calculator::factory()->times(3)->create();
        Calculator::factory()
            ->hasAttached(Business::factory())
            ->create();
        Calculator::factory()
            ->hasAttached($business1 = Business::factory()->create())
            ->create();
        Calculator::factory()
            ->hasAttached($business2 = Business::factory()->create())
            ->create();

        expect(Calculator::forBusinesses($business1, $business2)->count())->toBe(2);
    });

    it('checks if a calculator is for a person, business, or application', function () {
        $calculator = Calculator::factory()->create();

        expect($calculator)
            ->isForApplication()->toBeTrue()
            ->isForBusiness()->toBeFalse()
            ->isForPerson()->toBeFalse();

        $calculator
            ->businesses()
            ->attach(Business::factory()->create());

        expect($calculator->refresh())
            ->isForApplication()->toBeFalse()
            ->isForBusiness()->toBeTrue()
            ->isForPerson()->toBeFalse();

        $calculator
            ->people()
            ->attach(Person::factory()->create());

        expect($calculator->refresh())
            ->isForApplication()->toBeFalse()
            ->isForBusiness()->toBeTrue()
            ->isForPerson()->toBeTrue();
    });

    it('identifies a calculator for a person', function () {
        $calculator = Calculator::factory()
            ->hasAttached(Person::factory([
                'first_name' => 'Michael',
                'middle_name' => null,
                'last_name' => 'Dyrynda',
            ]))
            ->create();

        expect($calculator)->name->toBe('Michael Dyrynda');
    });

    it('identifies a calculator for a business', function () {
        $calculator = Calculator::factory()
            ->hasAttached(Business::factory([
                'business_legal_name' => "Mike's Crayon Emporium",
            ]))
            ->create();

        expect($calculator)->name->toBe("Mike's Crayon Emporium");
    });

    it('identifies a calculator for joint person or business', function () {
        $calculator = Calculator::factory()
            ->hasAttached(Person::factory([
                'first_name' => 'Michael',
                'middle_name' => null,
                'last_name' => 'Dyrynda',
            ]))
            ->hasAttached(Person::factory([
                'first_name' => 'Nell',
                'middle_name' => null,
                'last_name' => 'Doe',
            ]))
            ->hasAttached(Business::factory([
                'business_legal_name' => "Mike's Crayon Emporium",
            ]))
            ->create();

        expect($calculator)->name->toBe("Michael Dyrynda, Nell Doe, Mike's Crayon Emporium");
    });

    it('identifies a calculator for a consolidated group', function () {
        expect($calculator = Calculator::factory()->create())
            ->isForApplication()->toBeTrue();

        expect(Calculator::forConsolidatedGroup()->where('id', $calculator->id))->exists()->toBeTrue();

        expect($calculator = Calculator::factory()->hasAttached(Business::factory())->create())
            ->isForApplication()->toBeFalse();

        expect(Calculator::forConsolidatedGroup()->where('id', $calculator->id))->exists()->toBeFalse();

        expect($calculator = Calculator::factory()->hasAttached(Person::factory())->create())
            ->isForApplication()->toBeFalse();

        expect(Calculator::forConsolidatedGroup()->where('id', $calculator->id))->exists()->toBeFalse();
    });

    it('identifies whether or not a calculator should be aggregated', function () {
        expect(Calculator::factory()->make())
            ->shouldAggregate()
            ->toBeFalse();

        expect(Calculator::factory()->financialScorecard()->hasAttached(Business::factory())->create())
            ->shouldAggregate()
            ->toBeFalse();

        expect(Calculator::factory()->financialScorecard()->hasAttached(Person::factory())->create())
            ->shouldAggregate()
            ->toBeFalse();

        expect(Calculator::factory()->financialScorecard()->create())
            ->shouldAggregate()
            ->toBeTrue();
    });

    it('identifies an aggregate root', function () {
        expect(Calculator::factory()->financialScorecard()->withAggregateChildren()->create())
            ->isAggregateRoot()
            ->toBeTrue();

        expect(Calculator::factory()->financialScorecard()->make())
            ->isAggregateRoot()
            ->toBeFalse();
    });

    it('identifies the parent of an aggregate child calculator', function () {
        $parent = Calculator::factory()->financialScorecard()->withAggregateChildren()->create();
        $child = Calculator::find($parent->aggregate_children[0]);

        expect($child)->parent()->is($parent)->toBeTrue();
        expect($parent)->children()->contains($child)->toBeTrue();
    });

    it('can differentiate "for-loan" structured payments calculators from "quote" structured payment calculators', function () {
        $application = Application::factory()
            ->has(ApplicationQuote::factory()->lenderComparison())
            ->has(ApplicationQuote::factory()->loanCalculator())
            ->withLoan()
            ->has(Calculator::factory()->amortisation())
            ->create();

        expect($application->calculators)
            ->toHaveCount(2)
            ->first()->isForLoan()->toBeFalse()
            ->last()->isForLoan()->toBeTrue();
    });

    it('identifies a calculator for a user', function () {
        $calculator = Calculator::factory()
            ->for($user = User::factory()->create())
            ->create();

        expect($calculator->user->id)->toBe($user->id);
    });

    it('identifies for loan has related application', function () {
        $calculator = Calculator::factory()
            ->has(ApplicationQuote::factory()->lenderComparison())
            ->create([
                'application_id' => Application::factory()->create(),
            ]);

        expect($calculator->isForLoan())->toBeFalse();

        $calculator = Calculator::factory()->amortisation()
            ->has(ApplicationQuote::factory()->loanCalculator())
            ->create();

        expect($calculator->isForLoan())->toBeTrue();
    });

    it('scopes to standalone calculator', function () {
        Calculator::factory()
            ->create(['application_id' => null]);

        Calculator::factory()
            ->for(Application::factory()->create())
            ->create();

        expect(Calculator::standalone()->count())->toBeOne();
    });
});
