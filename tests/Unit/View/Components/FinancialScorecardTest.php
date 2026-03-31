<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustmentPeriod;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Nodifi\Money\Money;
use App\View\Components\CreditPapers\FinancialScorecard;
use Spatie\LaravelData\DataCollection;
use Tests\TestCase;

uses(TestCase::class);

describe('Financial scorecard pdf data', function () {
    beforeEach(function () {
        $this->collectedIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect([
            new CollectedIncomeExpenseAdjustment(
                id: 'CW2stD8F',
                description: 'Insurance',
                periods: CollectedIncomeExpenseAdjustmentPeriod::collect([
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2023',
                        amount: Money::make(12_000)
                    ),
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2024',
                        amount: Money::make(10_000)
                    ),
                ], DataCollection::class)
            ),
            new CollectedIncomeExpenseAdjustment(
                id: '4KIg9eqT',
                description: 'Rent',
                periods: CollectedIncomeExpenseAdjustmentPeriod::collect([
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2023',
                        amount: Money::make(23_000)
                    ),
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2024',
                        amount: Money::make(15_000)
                    ),
                ], DataCollection::class)
            ),
        ], DataCollection::class);

        $this->scorecard = new Scorecard(
            businessName: 'Consolidated Group',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'description',
            toYear: '2024',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect([period('2024', DataType::Interim, '3'), period('2023', DataType::Interim, '3')], DataCollection::class),
        );

        $this->financialScorecard = new FinancialScorecard($this->scorecard);
    });

    it('returns the list of incomes expense adjustments sorted by year and description', function () {
        expect($dto = $this->financialScorecard->incomeExpenseAdjustmentByYearAndDescription())
            ->toHaveCount(2)
            ->and($dto['Insurance'][0])
            ->year->toBe('2024')
            ->amount->toEqual(Money::make(10_000))
            ->and($dto['Insurance'][1])
            ->year->toBe('2023')
            ->amount->toEqual(Money::make(12_000))
            ->and($dto['Rent'][0])
            ->year->toBe('2024')
            ->amount->toEqual(Money::make(15_000))
            ->and($dto['Rent'][1])
            ->year->toBe('2023')
            ->amount->toEqual(Money::make(23_000));
    });

    it('returns zero if year has no adjustment with the given description', function () {
        $collectedIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect([
            new CollectedIncomeExpenseAdjustment(
                id: 'CW2stD8F',
                description: 'Insurance',
                periods: CollectedIncomeExpenseAdjustmentPeriod::collect([
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2023',
                        amount: Money::make(12_000)
                    ),
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2024',
                        amount: Money::make(10_000)
                    ),
                ], DataCollection::class)
            ),
            new CollectedIncomeExpenseAdjustment(
                id: '4KIg9eqT',
                description: 'Rent',
                periods: CollectedIncomeExpenseAdjustmentPeriod::collect([
                    new CollectedIncomeExpenseAdjustmentPeriod(
                        year: '2023',
                        amount: Money::make(23_000)
                    ),
                ], DataCollection::class)
            ),
        ], DataCollection::class);

        $this->scorecard->collectedIncomeExpenseAdjustments = $collectedIncomeExpenseAdjustments;
        expect($dto = $this->financialScorecard->incomeExpenseAdjustmentByYearAndDescription())
            ->toHaveCount(2)
            ->and($dto['Insurance'][0])
            ->year->toBe('2024')
            ->amount->toEqual(Money::make(10_000))
            ->and($dto['Insurance'][1])
            ->year->toBe('2023')
            ->amount->toEqual(Money::make(12_000))
            ->and($dto['Rent'][0])
            ->year->toBe('2024')
            ->amount->toEqual(Money::make(0))
            ->and($dto['Rent'][1])
            ->year->toBe('2023')
            ->amount->toEqual(Money::make(23_000));
    });

    it('handles years with null adjustments', function () {
        $this->scorecard->collectedIncomeExpenseAdjustments = new DataCollection(CollectedIncomeExpenseAdjustment::class, []);
        expect($this->financialScorecard->incomeExpenseAdjustmentByYearAndDescription()->toArray())
            ->toBeEmpty();
    });

    function period(
        string $year,
        DataType $dataType = DataType::Draft,
        string $numberOfMonths = '12',
    ): Period {
        return new Period(
            year: $year,
            dataType: $dataType,
            numberOfMonths: $numberOfMonths,
            operatingRevenue: Money::make(100_000),
            costOfGoodsSold: Money::make(40_000),
            netProfitBeforeTax: Money::make(60_000),
            taxPaid: Money::make(15_000),
            interestPaid: Money::make(0),
            depreciationAmount: Money::make(8_000),
            incomeExpenseAdjustments: null,
            ownersSalaryAdjustments: Money::make(30_000),
            dividends: Money::make(5_000),
        );
    }
});
