<?php

declare(strict_types=1);

use App\Calculators\Data\FinancialScorecardImportData;
use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Calculators\FinancialScorecards\Actions\ApplyImportedFinancialsToScorecard;
use App\Calculators\FinancialScorecards\Data\BalanceSheet;
use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\IncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\Lending;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Date::setTestNow('2026-01-01');
});

it('maps input data to scorecard categories', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(1_234.56),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection())
        ->toHaveCount(1)
        ->get(0)->operatingRevenue->toFloat()->toBe(1_234.56)
        ->get(0)->year->toBe('2025')
        ->get(0)->numberOfMonths->toBe('12');

    expect($result)
        ->toYear->toBe('2025')
        ->numberOfPeriods->toBe('1');
});

it('sums input data in scorecard categories', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(1_234.56),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(1_000.00),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection())
        ->toHaveCount(1)
        ->get(0)->operatingRevenue->toFloat()->toBe(2_234.56)
        ->get(0)->year->toBe('2025')
        ->get(0)->numberOfMonths->toBe('12');

    expect($result)
        ->toYear->toBe('2025')
        ->numberOfPeriods->toBe('1');
});

it('merges new data into existing data in scorecard periods', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '4',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(8_562_031),
                        costOfGoodsSold: Money::make(8_144_361),
                        netProfitBeforeTax: Money::make(-340_874),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(22_305),
                        depreciationAmount: Money::make(1_286),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(627),
                            accountsReceivable: Money::make(948_389),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(22_384),
                            totalAssets: Money::make(2_807_600),
                            totalCurrentAssets: Money::make(1_001_368),
                            accountsPayable: Money::make(1_577_133),
                            totalLiabilities: Money::make(2_793_216),
                            totalCurrentLiabilities: Money::make(1_880_921),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(303_851),
                            nonCurrentLoans: Money::make(201_517),
                        )
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(1_234.56),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(1_000.00),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection())
        ->toHaveCount(1)
        ->get(0)->operatingRevenue->toFloat()->toBe(2_234.56) // Overridden.
        ->get(0)->costOfGoodsSold->toFloat()->toBe(8_144_361.0) // Not overridden.
        ->get(0)->year->toBe('2025')
        ->get(0)->numberOfMonths->toBe('12');

    expect($result)
        ->toYear->toBe('2025')
        ->numberOfPeriods->toBe('1');
});

it('throws an exception when the calculator is not a financial scorecard', function () {
    $calculator = Calculator::factory()->create();

    app(ApplyImportedFinancialsToScorecard::class)->__invoke($calculator, collect());
})->throws('Calculator must be a financial scorecard.');

it('maps all income statement categories to a new period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::CostOfGoodsSold,
            value: new Money(40_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::NetProfitBeforeTax,
            value: new Money(30_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::TaxPaid,
            value: new Money(9_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::InterestPaid,
            value: new Money(5_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::DepreciationAndAmortisation,
            value: new Money(3_500),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::Dividends,
            value: new Money(12_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0))
        ->year->toBe('2025')
        ->operatingRevenue->toFloat()->toBe(100_000.0)
        ->costOfGoodsSold->toFloat()->toBe(40_000.0)
        ->netProfitBeforeTax->toFloat()->toBe(30_000.0)
        ->taxPaid->toFloat()->toBe(9_000.0)
        ->interestPaid->toFloat()->toBe(5_000.0)
        ->depreciationAmount->toFloat()->toBe(3_500.0)
        ->dividends->toFloat()->toBe(12_000.0);
});

it('maps all balance sheet categories to a new period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::Cash,
            value: new Money(50_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::AccountsReceivable,
            value: new Money(120_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::Inventory,
            value: new Money(80_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::FixedAssets,
            value: new Money(200_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::TotalAssets,
            value: new Money(500_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::TotalCurrentAssets,
            value: new Money(250_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::AccountsPayable,
            value: new Money(60_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::TotalLiabilities,
            value: new Money(180_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::TotalCurrentLiabilities,
            value: new Money(90_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0)->balanceSheet)
        ->cash->toFloat()->toBe(50_000.0)
        ->accountsReceivable->toFloat()->toBe(120_000.0)
        ->inventory->toFloat()->toBe(80_000.0)
        ->fixedAssets->toFloat()->toBe(200_000.0)
        ->totalAssets->toFloat()->toBe(500_000.0)
        ->totalCurrentAssets->toFloat()->toBe(250_000.0)
        ->accountsPayable->toFloat()->toBe(60_000.0)
        ->totalLiabilities->toFloat()->toBe(180_000.0)
        ->totalCurrentLiabilities->toFloat()->toBe(90_000.0);
});

it('maps lending categories to a new period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::LoansCurrent,
            value: new Money(75_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::LoansNonCurrent,
            value: new Money(350_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0)->lending)
        ->currentLoans->toFloat()->toBe(75_000.0)
        ->nonCurrentLoans->toFloat()->toBe(350_000.0);
});

it('preserves existing income statement values not present in the imported data', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(100_000),
                        costOfGoodsSold: Money::make(40_000),
                        netProfitBeforeTax: Money::make(30_000),
                        taxPaid: Money::make(9_000),
                        interestPaid: Money::make(5_000),
                        depreciationAmount: Money::make(3_500),
                        ownersSalaryAdjustments: Money::make(15_000),
                        dividends: Money::make(12_000),
                        amortisationAmount: Money::make(4_200),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(999_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0))
        ->operatingRevenue->toFloat()->toBe(999_000.0)
        ->costOfGoodsSold->toFloat()->toBe(40_000.0)
        ->netProfitBeforeTax->toFloat()->toBe(30_000.0)
        ->taxPaid->toFloat()->toBe(9_000.0)
        ->interestPaid->toFloat()->toBe(5_000.0)
        ->depreciationAmount->toFloat()->toBe(3_500.0)
        ->dividends->toFloat()->toBe(12_000.0)
        ->ownersSalaryAdjustments->toFloat()->toBe(15_000.0)
        ->amortisationAmount->toFloat()->toBe(4_200.0);
});

it('preserves existing balance sheet values not present in the imported data', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(10_000),
                            accountsReceivable: Money::make(20_000),
                            inventory: Money::make(30_000),
                            fixedAssets: Money::make(40_000),
                            totalAssets: Money::make(150_000),
                            totalCurrentAssets: Money::make(60_000),
                            accountsPayable: Money::make(15_000),
                            totalLiabilities: Money::make(70_000),
                            totalCurrentLiabilities: Money::make(35_000),
                        ),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::Cash,
            value: new Money(99_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0)->balanceSheet)
        ->cash->toFloat()->toBe(99_000.0)
        ->accountsReceivable->toFloat()->toBe(20_000.0)
        ->inventory->toFloat()->toBe(30_000.0)
        ->fixedAssets->toFloat()->toBe(40_000.0)
        ->totalAssets->toFloat()->toBe(150_000.0)
        ->totalCurrentAssets->toFloat()->toBe(60_000.0)
        ->accountsPayable->toFloat()->toBe(15_000.0)
        ->totalLiabilities->toFloat()->toBe(70_000.0)
        ->totalCurrentLiabilities->toFloat()->toBe(35_000.0);
});

it('preserves existing lending values not present in the imported data', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        lending: new Lending(
                            currentLoans: Money::make(50_000),
                            nonCurrentLoans: Money::make(200_000),
                        ),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::LoansCurrent,
            value: new Money(75_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0)->lending)
        ->currentLoans->toFloat()->toBe(75_000.0)
        ->nonCurrentLoans->toFloat()->toBe(200_000.0);
});

it('preserves incomeExpenseAdjustments from the existing period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        incomeExpenseAdjustments: IncomeExpenseAdjustment::collect(
                            items: [
                                new IncomeExpenseAdjustment(
                                    id: 'adjustment-1',
                                    description: 'One-off consulting fee',
                                    amount: Money::make(8_000),
                                ),
                            ],
                            into: DataCollection::class,
                        ),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0)->incomeExpenseAdjustments->toCollection())
        ->toHaveCount(1)
        ->get(0)->id->toBe('adjustment-1')
        ->get(0)->amount->toFloat()->toBe(8_000.0);
});

it('does not override toYear or numberOfPeriods when the existing scorecard is more recent', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '3',
            toYear: '2026',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2026',
                        dataType: DataType::Draft,
                        numberOfMonths: '6',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(50_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result)
        ->toYear->toBe('2026')
        ->numberOfPeriods->toBe('3');
});

it('updates toYear and numberOfPeriods when the imported data has a more recent year', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2023',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2023',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result)
        ->toYear->toBe('2025')
        ->numberOfPeriods->toBe('1');
});

it('limits numberOfPeriods to 4 when more than 4 years are imported', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2019',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2019',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(year: '2021', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(10_000)),
        new FinancialScorecardImportData(year: '2022', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(20_000)),
        new FinancialScorecardImportData(year: '2023', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(30_000)),
        new FinancialScorecardImportData(year: '2024', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(40_000)),
        new FinancialScorecardImportData(year: '2025', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(50_000)),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result)
        ->toYear->toBe('2025')
        ->numberOfPeriods->toBe('4');
});

it('creates a period for each distinct imported year', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2019',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2019',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(year: '2023', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(30_000)),
        new FinancialScorecardImportData(year: '2024', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(40_000)),
        new FinancialScorecardImportData(year: '2025', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(50_000)),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    $periods = $result->periods->toCollection();

    expect($periods)->toHaveCount(3);
    expect($periods->firstWhere('year', '2023'))->operatingRevenue->toFloat()->toBe(30_000.0);
    expect($periods->firstWhere('year', '2024'))->operatingRevenue->toFloat()->toBe(40_000.0);
    expect($periods->firstWhere('year', '2025'))->operatingRevenue->toFloat()->toBe(50_000.0);
});

it('moves periods outside the toYear range to collectedPeriods', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2019',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2019',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(year: '2021', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(10_000)),
        new FinancialScorecardImportData(year: '2022', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(20_000)),
        new FinancialScorecardImportData(year: '2023', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(30_000)),
        new FinancialScorecardImportData(year: '2024', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(40_000)),
        new FinancialScorecardImportData(year: '2025', numberOfMonths: '12', dataType: DataType::Finalised, category: FinancialScorecardImportCategory::OperatingRevenue, value: new Money(50_000)),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    $periods = $result->periods->toCollection();
    $collectedPeriods = $result->collectedPeriods->toCollection();

    expect($periods)
        ->toHaveCount(4)
        ->contains(fn ($p) => $p->year === '2022')->toBeTrue()
        ->contains(fn ($p) => $p->year === '2023')->toBeTrue()
        ->contains(fn ($p) => $p->year === '2024')->toBeTrue()
        ->contains(fn ($p) => $p->year === '2025')->toBeTrue();

    expect($collectedPeriods)
        ->toHaveCount(2)
        ->contains(fn ($p) => $p->year === '2019')->toBeTrue()
        ->contains(fn ($p) => $p->year === '2021')->toBeTrue();
});

it('uses the months and data type of the first mapping item when there are multiple for an existing period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '1',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '6',
            dataType: DataType::Interim,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::CostOfGoodsSold,
            value: new Money(40_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0))
        ->numberOfMonths->toBe('6')
        ->dataType->toBe(DataType::Interim);
});

it('uses the months and data type of the existing period when there are no mapping items for that year', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $scorecard->update([
        'input' => new Scorecard(
            businessName: 'Test',
            businessId: '',
            periodType: PeriodType::Financial,
            description: '',
            numberOfPeriods: '2',
            toYear: '2025',
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            periods: Period::collect(
                items: [
                    new Period(
                        year: '2025',
                        dataType: DataType::Interim,
                        numberOfMonths: '9',
                        operatingRevenue: Money::make(0),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(0),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(0),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                    ),
                ],
                into: DataCollection::class,
            ),
        ),
    ]);

    $input = collect([
        new FinancialScorecardImportData(
            year: '2024',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->firstWhere('year', '2025'))
        ->numberOfMonths->toBe('9')
        ->dataType->toBe(DataType::Interim);
});

it('uses the months and data type of the first mapping item when there are multiple for a new period', function () {
    $scorecard = Calculator::factory()
        ->financialScorecard()
        ->create();

    $input = collect([
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '6',
            dataType: DataType::Interim,
            category: FinancialScorecardImportCategory::OperatingRevenue,
            value: new Money(100_000),
        ),
        new FinancialScorecardImportData(
            year: '2025',
            numberOfMonths: '12',
            dataType: DataType::Finalised,
            category: FinancialScorecardImportCategory::CostOfGoodsSold,
            value: new Money(40_000),
        ),
    ]);

    $result = app(ApplyImportedFinancialsToScorecard::class)->__invoke($scorecard, $input);

    expect($result->periods->toCollection()->get(0))
        ->numberOfMonths->toBe('6')
        ->dataType->toBe(DataType::Interim);
});
