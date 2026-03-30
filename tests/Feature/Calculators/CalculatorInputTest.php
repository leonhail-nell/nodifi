<?php

declare(strict_types=1);

use App\Calculators\BusinessActivityStatements\BusinessActivityStatement;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorOutput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\FinancialScorecard;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Output as PropertyDevelopmentFundingWorksheetOutput;
use App\Calculators\PropertyDevelopmentFundingWorksheets\PropertyDevelopmentFundingWorksheet;
use App\Calculators\StatementsOfPosition\Data\Output as StatementOfPositionOutput;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Calculators\StructuredPayments\Amortisation;
use App\Calculators\StructuredPayments\Data\Output as AmortisationCalculatorOutput;
use App\Calculators\WALE\Data\Output as WaleOutput;
use App\Calculators\WALE\WaleCalculator;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('the serialisation process of calculator inputs.', function () {
    it('calculates a calculator from database input', function ($class, $type, $input, $output) {
        $calculator = Calculator::factory()->create();

        $calculator->setRawAttributes([
            'type' => $type->value,
            'input' => json_encode($this->fixture($input)),
        ]);

        $calculator->save();

        // The scorecard works differently from the other ones.
        if ($type === CalculatorType::FinancialScorecard) {
            expect($calculator->input)->toBeInstanceOf($output);
        } else {
            expect(app($class)->__invoke($calculator->input))->toBeInstanceOf($output);
        }
    })
        ->with([
            'Business Activity Statement (Initial Data Structure)' => [
                'class' => BusinessActivityStatement::class,
                'type' => CalculatorType::BusinessActivityStatement,
                'input' => 'calculators-business-activity-statement',
                'output' => BasCalculatorOutput::class,
            ],
            'Financial Scorecard (Initial Data Structure)' => [
                'class' => FinancialScorecard::class,
                'type' => CalculatorType::FinancialScorecard,
                'input' => 'calculators-financial-scorecard',
                'output' => Scorecard::class,
            ],
            'Financial Scorecard (With income expense adjustments)' => [
                'class' => FinancialScorecard::class,
                'type' => CalculatorType::FinancialScorecard,
                'input' => 'calculators-financial-scorecard-with-income-adjustments',
                'output' => Scorecard::class,
            ],
            'Financial Scorecard (Legacy grossMargin as MoneyData)' => [
                'class' => FinancialScorecard::class,
                'type' => CalculatorType::FinancialScorecard,
                'input' => 'calculators-financial-scorecard-legacy-gross-margin',
                'output' => Scorecard::class,
            ],
            'WALE (Initial Data Structure)' => [
                'class' => WaleCalculator::class,
                'type' => CalculatorType::WeightedAverageLeaseExpiry,
                'input' => 'calculators-wale',
                'output' => WaleOutput::class,
            ],
            'Statement of Position (Initial Data Structure)' => [
                'class' => StatementOfPosition::class,
                'type' => CalculatorType::StatementOfPosition,
                'input' => 'calculators-statement-of-position',
                'output' => StatementOfPositionOutput::class,
            ],
            'Property Development Funding Worksheet (Initial Data Strcture)' => [
                'class' => PropertyDevelopmentFundingWorksheet::class,
                'type' => CalculatorType::PropertyDevelopmentFundingWorksheet,
                'input' => 'calculators-property-development-funding-worksheet',
                'output' => PropertyDevelopmentFundingWorksheetOutput::class,
            ],
            'Amortisation Calculator' => [
                'class' => Amortisation::class,
                'type' => CalculatorType::AmortisationCalculator,
                'input' => 'calculators-amortisation-calculator',
                'output' => AmortisationCalculatorOutput::class,
            ],
        ]);

    it('recomputes grossProfit and grossMargin from legacy JSON with grossMargin as MoneyData', function () {
        $calculator = Calculator::factory()->create();

        $calculator->setRawAttributes([
            'type' => CalculatorType::FinancialScorecard->value,
            'input' => json_encode($this->fixture('calculators-financial-scorecard-legacy-gross-margin')),
        ]);

        $calculator->save();

        $scorecard = $calculator->input;
        $period = $scorecard->periods->first();

        expect($period)
            ->toBeInstanceOf(Period::class)
            ->grossProfit->toEqual(Money::make(27_376_090))
            ->grossMargin->toEqual(46.58);
    });
});
