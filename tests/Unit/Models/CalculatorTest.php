<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Calculators\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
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
            ->for(Business::factory()->create())
            ->create();
        Calculator::factory()
            ->for($business1 = Business::factory()->create())
            ->create();
        Calculator::factory()
            ->for($business2 = Business::factory()->create())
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
            ->business()
            ->associate(Business::factory()->create())
            ->save();

        expect($calculator)
            ->isForApplication()->toBeFalse()
            ->isForBusiness()->toBeTrue()
            ->isForPerson()->toBeFalse();

        $calculator
            ->person()
            ->associate(Person::factory()->create())
            ->save();

        expect($calculator)
            ->isForApplication()->toBeFalse()
            ->isForBusiness()->toBeTrue()
            ->isForPerson()->toBeTrue();
    });
});
