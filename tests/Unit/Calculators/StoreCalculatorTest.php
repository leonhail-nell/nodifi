<?php

declare(strict_types=1);

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
);

describe(StoreCalculatorAction::class, function () {
    it('creates default input and analysis for financial scorecards', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $application = Application::factory()->create();

        $calculator = (new StoreCalculatorAction())->__invoke(
            type: CalculatorType::FinancialScorecard,
            application: $application,
        );

        expect($calculator->analysis)->not->toBeNull();
        expect($calculator->input)->not->toBeNull();
    });

    it('creates a consolidated group financial scorecard', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $application = Application::factory()->create();

        $scorecard1 = Calculator::factory()->financialScorecard()->create();
        $scorecard2 = Calculator::factory()->financialScorecard()->create();

        $calculator = (new StoreCalculatorAction())->__invoke(
            type: CalculatorType::FinancialScorecard,
            aggregateChildren: collect([$scorecard1->id, $scorecard2->id]),
            application: $application
        );

        expect($calculator)
            ->isAggregateRoot()->toBe(true)
            ->aggregate_children->toHaveCount(2)
            ->and($calculator->input->periods->first())
            ->operatingRevenue->toEqual($scorecard1->input->periods->first()->operatingRevenue->add($scorecard2->input->periods->first()->operatingRevenue));
    });
});
