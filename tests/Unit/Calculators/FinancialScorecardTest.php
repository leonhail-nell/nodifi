<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\Data\FinancialAnalysis\BusinessValueData;
use App\Calculators\Data\FinancialAnalysis\CashFlowData;
use App\Calculators\Data\FinancialAnalysis\FundingAndServicingData;
use App\Calculators\Data\FinancialAnalysis\ProfitabilityData;
use App\Calculators\FinancialScorecards\Data\Annualisation\BalanceSheet as AnnualisedBalanceSheet;
use App\Calculators\FinancialScorecards\Data\Annualisation\BalanceSheetReview;
use App\Calculators\FinancialScorecards\Data\Annualisation\Variations;
use App\Calculators\FinancialScorecards\Data\AnnualisationCommentary;
use App\Calculators\FinancialScorecards\Data\BalanceSheet;
use App\Calculators\FinancialScorecards\Data\BusinessValuationData;
use App\Calculators\FinancialScorecards\Data\CashFlow;
use App\Calculators\FinancialScorecards\Data\CashRatio;
use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecards\Data\IncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\Lending;
use App\Calculators\FinancialScorecards\Data\LiquidityRatios;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Profitability;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Data\ServicingRatios;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;
use App\Models\Application\Calculator;
use App\Models\Application\FinancialAnalysis;
use App\Nodifi\Money\Money;
use InvalidArgumentException;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('Financial Scorecard calculator', function () {
    beforeEach(function () {
        $this->collectedOtherIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect([
            [
                'id' => 'other-adjustment-1',
                'description' => 'my first other adjustment',
                'amount' => '0',
                'periods' => [
                    [
                        'year' => '2020',
                        'amount' => '100',
                    ],
                    [
                        'year' => '2022',
                        'amount' => '50',
                    ],
                ],
            ],
            [
                'id' => 'other-adjustment-2',
                'description' => 'my second other adjustment',
                'amount' => '0',
                'periods' => [
                    [
                        'year' => '2020',
                        'amount' => '200',
                    ],
                    [
                        'year' => '2021',
                        'amount' => '-75',
                    ],
                ],
            ],
        ], DataCollection::class);

        $this->collectedIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect([
            [
                'id' => 'income-adjustment-1',
                'description' => 'my first income adjustment',
                'amount' => '0',
                'periods' => [
                    [
                        'year' => '2020',
                        'amount' => '40',
                    ],
                    [
                        'year' => '2022',
                        'amount' => '12',
                    ],
                ],
            ],
            [
                'id' => 'income-adjustment-2',
                'description' => 'my second income adjustment',
                'amount' => '0',
                'periods' => [
                    [
                        'year' => '2020',
                        'amount' => '40',
                    ],
                    [
                        'year' => '2021',
                        'amount' => '-23',
                    ],
                ],
            ],
        ], DataCollection::class);
    });

    it('generates a financial analysis from a scorecard', function () {
        $scorecard = new Scorecard(
            businessName: "Mike's Crayon Emporium",
            businessId: 'id',
            numberOfPeriods: '2',
            periodType: PeriodType::Financial,
            description: "Mike's Elite Crayon Emporium",
            toYear: '2024',
            periods: Period::collect([periodCle2020(), periodCle2021()], DataCollection::class),
            collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
            collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
        );
        expect(new FinancialAnalysisData($scorecard))
            ->profitabilities->toHaveCount(2)
            ->cashFlows->toHaveCount(2);
    });

    it('calculates scorecard numbers correctly', function () {
        expect(periodCle2020())
            ->netProfitAfterTax->toEqual(Money::make(540_000))
            ->netProfitBeforeTax->toEqual(Money::make(670_000))
            ->ebitda->toEqual(Money::make(836_432))
            ->grossProfit->toEqual(Money::make(3_050_000))
            ->grossMargin->toEqual(76.25)
            ->netProfitAfterTax->toEqual(Money::make(540_000));

        expect(periodCle2021())
            ->ebitda->toEqual(Money::make(851_544))
            ->operatingExpenses->toEqual(Money::make(2_673_456));
    });

    it('calculates lending numbers correctly', function () {
        expect(periodCle2020())
            ->lending->totalExistingLending->toEqual(Money::make(1_900_000));
    });

    it('it pairs periods correctly for profitability', function () {
        $profitability = Profitability::fromPeriods(
            period('2020'),
            period('2021'),
            period('2022'),
            period('2023'),
        );

        expect($profitability)
            ->toHaveCount(4)
            ->and($profitability[0])
            ->year->toEqual(2020)
            ->period2->year->toEqual(2020)
            ->and($profitability[1])
            ->year->toEqual(2021)
            ->period1->year->toEqual(2020)
            ->period2->year->toEqual(2021)
            ->and($profitability[2])
            ->year->toEqual(2022)
            ->period1->year->toEqual(2021)
            ->period2->year->toEqual(2022)
            ->and($profitability[3])
            ->year->toEqual(2023)
            ->period1->year->toEqual(2022)
            ->period2->year->toEqual(2023);
    });

    it('calculates correct values for profitability', function () {
        $profitability = Profitability::fromPeriods(
            periodCle2020(),
            periodCle2021(),
        );

        expect($profitability)
            ->toHaveCount(2)
            ->and($profitability[0])
            ->grossProfitMarginPercentage->toEqual(76.25)
            ->netProfitMarginPercentage->toEqual(16.75)
            ->ebitda->toEqual(Money::make(836_432))
            ->revenueGrowth->toBeNull()
            ->returnOnAssets->toBeNull()
            ->returnOnEquity->toBeNull()
            ->and($profitability[1])
            ->ebitda->toEqual(Money::make(851_544))
            ->revenueGrowth->toEqual(25)
            ->returnOnAssets->toEqual(23.75)
            ->returnOnEquity->toEqual(69.57)
            ->grossProfitMarginPercentage->toEqual(70.5)
            ->netProfitMarginPercentage->toEqual(15.6);
    });

    it('calculates cash ratios', function () {
        expect(CashRatio::from(periodCle2020()))
            ->receivableDays->toEqual(20.08)
            ->inventoryDays->toEqual(38.42)
            ->payablesDays->toEqual(51.68)
            ->workingCapitalDays->toEqual(6.82);
    });

    it('calculates cash flow', function () {
        expect(new CashFlow(periodCle2020(), periodCle2021()))
            ->cashReceivedFromCustomers->toEqual(Money::make(4_810_000))
            ->cashPaidToSuppliers->toEqual(Money::make(1_464_500))
            ->grossCashMargin->toEqual(Money::make(3_345_500))
            ->netCashProfit->toEqual(Money::make(672_044));
    });

    it('calculates liquidity ratios', function () {
        expect(new LiquidityRatios(periodCle2020()))
            ->currentRatio->toEqual(2.75)
            ->quickRatio->toEqual(2.32)
            ->cashRatio->toEqual(0.26);
    });

    it('calculates liquidity when assets and liabilities are not specified', function () {
        $liquidity = new LiquidityRatios(new Period(
            year: '2024',
            dataType: DataType::Draft,
            numberOfMonths: '12',
            operatingRevenue: Money::make(rand(0, 100000)),
            costOfGoodsSold: Money::make(rand(0, 100000)),
            netProfitBeforeTax: Money::make(rand(0, 100000)),
            taxPaid: Money::make(rand(0, 100_000)),
            interestPaid: Money::make(rand(0, 100_000)),
            depreciationAmount: Money::make(rand(0, 100_000)),
            incomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
                [
                    'id' => '1',
                    'description' => 'PAYG',
                    'amount' => Money::make(rand(0, 100_000)),
                ],
            ], DataCollection::class),
            ownersSalaryAdjustments: Money::make(rand(0, 100_000)),
            dividends: Money::make(rand(0, 100_000)),
            balanceSheet: new BalanceSheet(
                numberOfMonths: '12',
                cash: Money::make(rand(0, 100_000)),
                accountsReceivable: Money::make(rand(0, 100_000)),
                inventory: Money::make(rand(0, 100_000)),
                fixedAssets: Money::make(rand(0, 100_000)),
                totalAssets: Money::make(rand(0, 100_000)),
                totalCurrentAssets: Money::make(0),
                accountsPayable: Money::make(rand(0, 100_000)),
                totalLiabilities: Money::make(rand(0, 100_000)),
                totalCurrentLiabilities: Money::make(0),
            ),
            lending: new Lending(
                currentLoans: Money::make(rand(0, 100_000)),
                nonCurrentLoans: Money::make(rand(0, 100_000)),
            )
        ));

        expect($liquidity)
            ->cashRatio->toBe(0.0)
            ->currentRatio->toBe(0.0)
            ->quickRatio->toBe(0.0);
    });

    it('calculates servicing ratios', function () {
        expect(ServicingRatios::from(periodCle2020()))
            ->debtToAssets->toEqual(0.59)
            ->debtToEquity->toEqual(3.18)
            ->debtToEbitda->toEqual(2.27)
            ->interestCover->toEqual(10.38);
    });

    it('calculates servicing ratios where existing lending is not specified', function () {
        $liquidity = new ServicingRatios(new Period(
            year: '2024',
            dataType: DataType::Draft,
            numberOfMonths: '12',
            operatingRevenue: Money::make(rand(0, 100000)),
            costOfGoodsSold: Money::make(rand(0, 100000)),
            netProfitBeforeTax: Money::make(0),
            taxPaid: Money::make(rand(0, 100_000)),
            interestPaid: Money::make(0),
            depreciationAmount: Money::make(0),
            incomeExpenseAdjustments: null,
            ownersSalaryAdjustments: Money::make(0),
            dividends: Money::make(rand(0, 100_000)),
            balanceSheet: new BalanceSheet(
                numberOfMonths: '12',
                cash: Money::make(rand(0, 100_000)),
                accountsReceivable: Money::make(rand(0, 100_000)),
                inventory: Money::make(rand(0, 100_000)),
                fixedAssets: Money::make(rand(0, 100_000)),
                totalAssets: Money::make(0),
                totalCurrentAssets: Money::make(0),
                accountsPayable: Money::make(rand(0, 100_000)),
                totalLiabilities: Money::make(0),
                totalCurrentLiabilities: Money::make(0),
            ),
            lending: new Lending(
                currentLoans: Money::make(0),
                nonCurrentLoans: Money::make(0),
            )
        ));

        expect($liquidity)
            ->debtToAssets->toBe(0.0)
            ->debtToEquity->toBe(0.0)
            ->debtToEbitda->toBe(0.0)
            ->interestCover->toBe(0.0);
    });

    it('calculates business valuation', function () {
        expect(new BusinessValuationData(periodCle2020(), '2020', 5.0))
            ->indicativeValuation->toEqual(Money::make(4_182_160));
    });

    it('can annualise an interim period', function () {
        expect(period('2024', DataType::Interim, '3')->annualise())
            ->numberOfMonths->toBe('12')
            ->operatingRevenue->toEqual(Money::make(400_000))
            ->costOfGoodsSold->toEqual(Money::make(160_000))
            ->grossProfit->toEqual(Money::make(240_000))
            ->netProfitBeforeTax->toEqual(Money::make(240_000))
            ->netProfitAfterTax->toEqual(Money::make(180_000))
            ->interestPaid->toEqual(Money::make(0))
            ->depreciationAmount->toEqual(Money::make(32_000))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(120_000))
            ->ownersSalaryAdjustments->toEqual(Money::make(120_000))
            ->ebitda->toEqual(Money::make(392_000));
    });

    it('can annualise an interim period with the list of expense adjustments', function () {
        $period = period('2024', DataType::Interim, '3');
        $period->incomeExpenseAdjustments = IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'PAYG',
                'amount' => 12_000,
            ],
            [
                'id' => '2',
                'description' => 'Rent',
                'amount' => 23_000,
            ],
        ], DataCollection::class);

        expect($period->annualise())
            ->numberOfMonths->toBe('12')
            ->operatingRevenue->toEqual(Money::make(400_000))
            ->costOfGoodsSold->toEqual(Money::make(160_000))
            ->grossProfit->toEqual(Money::make(240_000))
            ->netProfitBeforeTax->toEqual(Money::make(240_000))
            ->netProfitAfterTax->toEqual(Money::make(180_000))
            ->interestPaid->toEqual(Money::make(0))
            ->depreciationAmount->toEqual(Money::make(32_000))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(140_000))
            ->ownersSalaryAdjustments->toEqual(Money::make(120_000))
            ->ebitda->toEqual(Money::make(412_000));
    });

    it('can update an already annualised period', function () {
        expect(period('2024', DataType::Annualised, '12')->annualise())
            ->numberOfMonths->toBe('12')
            ->operatingRevenue->toEqual(Money::make(100_000))
            ->costOfGoodsSold->toEqual(Money::make(40_000))
            ->grossProfit->toEqual(Money::make(60_000))
            ->netProfitBeforeTax->toEqual(Money::make(60_000))
            ->netProfitAfterTax->toEqual(Money::make(45_000))
            ->interestPaid->toEqual(Money::make(0))
            ->depreciationAmount->toEqual(Money::make(8_000))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000))
            ->ownersSalaryAdjustments->toEqual(Money::make(30_000))
            ->ebitda->toEqual(Money::make(98_000));
    });

    it('only allows annualising interim or pre-annualised periods', function () {
        period('2024', DataType::Draft, '3')->annualise();
    })->throws(InvalidArgumentException::class);

    it('only allows overriding annualised periods if the months are set correctly', function () {
        period('2024', DataType::Annualised, '3')->annualise();
    })->throws(InvalidArgumentException::class);

    it('allows annualisation commentary when data type is annualised', function () {
        $period = period('2024', DataType::Annualised, '3', new AnnualisationCommentary(
            variations: new Variations(
                price: 'this is some price variation',
                cogs: 'this is some cogs variation',
                overheads: 'these are some overheads variations',
                sales: 'this is some sales variation',
            ),
            balanceSheet: new AnnualisedBalanceSheet(
                creditorTermsOfTrade: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some creditor comments',
                ),
                debitorTermsOfTrade: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some debitor comments',
                ),
                inventoryTurnover: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some inventory turnover comments',
                ),
            )
        ));

        expect($period->annualisationCommentary)
            ->variations->toBeInstanceOf(Variations::class)
            ->balanceSheet->toBeInstanceOf(AnnualisedBalanceSheet::class)
            ->balanceSheet->creditorTermsOfTrade->toBeInstanceOf(BalanceSheetReview::class)
            ->balanceSheet->debitorTermsOfTrade->toBeInstanceOf(BalanceSheetReview::class)
            ->balanceSheet->inventoryTurnover->toBeInstanceOf(BalanceSheetReview::class);
    });

    it('disallows annualisation commentary unless data type is annualised', function () {
        $period = period('2024', DataType::Draft, '3', new AnnualisationCommentary(
            variations: new Variations(
                price: 'this is some price variation',
                cogs: 'this is some cogs variation',
                overheads: 'these are some overheads variations',
                sales: 'this is some sales variation',
            ),
            balanceSheet: new AnnualisedBalanceSheet(
                creditorTermsOfTrade: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some creditor comments',
                ),
                debitorTermsOfTrade: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some debitor comments',
                ),
                inventoryTurnover: new BalanceSheetReview(
                    days: '90',
                    comments: 'these are some inventory turnover comments',
                ),
            )
        ));

        expect($period->annualisationCommentary)->toBeNull();
    });

    it('can aggregate scorecards', function () {
        $consolidatedGroup = new Scorecard(
            businessName: 'Consolidated Group',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'description',
            toYear: '2022',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(Period::collect([
                periodCle2020(),
                periodCle2021(),
            ], DataCollection::class)),
        );

        $aggregateChild = new Scorecard(
            businessName: 'Aggregated Child',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'child description',
            toYear: '2023',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(Period::collect([
                periodCle2021(),
                period('2022', DataType::Finalised),
            ], DataCollection::class)),
        );

        expect($aggregated = $consolidatedGroup->aggregate($aggregateChild))
            ->numberOfPeriods->toBe('3')
            ->periods->toHaveCount(3)

            // 2020 aggregated data
            ->and($aggregated->periods[0])
            ->year->toBe('2020')
            ->operatingRevenue->toEqual(Money::make(4_000_000))
            ->costOfGoodsSold->toEqual(Money::make(950_000))
            ->netProfitBeforeTax->toEqual(Money::make(670_000))
            ->taxPaid->toEqual(Money::make(130_000))
            ->interestPaid->toEqual(Money::make(80_000))
            ->depreciationAmount->toEqual(Money::make(6_432))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(80000))
            ->ownersSalaryAdjustments->toEqual(Money::make(-150_000))
            ->dividends->toEqual(Money::make(175_000))

            ->and($aggregated->periods[0]->balanceSheet)
            ->cash->toEqual(Money::make(62_300))
            ->accountsReceivable->toEqual(Money::make(220_000))
            ->inventory->toEqual(Money::make(100_000))
            ->fixedAssets->toEqual(Money::make(130_000))
            ->totalAssets->toEqual(Money::make(3_197_163))
            ->totalCurrentAssets->toEqual(Money::make(650_000))
            ->accountsPayable->toEqual(Money::make(134_500))
            ->totalLiabilities->toEqual(Money::make(2_600_000))
            ->totalCurrentLiabilities->toEqual(Money::make(236_566))

            ->and($aggregated->periods[0]->lending)
            ->currentLoans->toEqual(Money::make(100_000))
            ->nonCurrentLoans->toEqual(Money::make(1_800_000))

            // 2021 aggregated data
            ->and($aggregated->periods[1])
            ->year->toBe('2021')
            ->dataType->toBe(DataType::Draft)
            ->numberOfMonths->toBe('12')
            ->operatingRevenue->toEqual(Money::make(10_000_000))
            ->costOfGoodsSold->toEqual(Money::make(2_950_000))
            ->netProfitBeforeTax->toEqual(Money::make(1_560_000))
            ->taxPaid->toEqual(Money::make(350_000))
            ->interestPaid->toEqual(Money::make(164_000))
            ->depreciationAmount->toEqual(Money::make(25_088))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(-46_000))
            ->ownersSalaryAdjustments->toEqual(Money::make(-300_000))
            ->dividends->toEqual(Money::make(250_000))

            ->and($aggregated->periods[1]->balanceSheet)
            ->cash->toEqual(Money::make(112_676))
            ->accountsReceivable->toEqual(Money::make(820_000))
            ->inventory->toEqual(Money::make(460_000))
            ->fixedAssets->toEqual(Money::make(90_000))
            ->totalAssets->toEqual(Money::make(6_742_164))
            ->totalCurrentAssets->toEqual(Money::make(1_600_000))
            ->accountsPayable->toEqual(Money::make(550_000))
            ->totalLiabilities->toEqual(Money::make(5_600_000))
            ->totalCurrentLiabilities->toEqual(Money::make(850_000))

            ->and($aggregated->periods[1]->lending)
            ->currentLoans->toEqual(Money::make(200_000))
            ->nonCurrentLoans->toEqual(Money::make(60_000))

            // 2022 aggregated data
            ->and($aggregated->periods[2])
            ->year->toBe('2022')
            ->dataType->toBe(DataType::Draft)
            ->numberOfMonths->toBe('12')
            ->operatingRevenue->toEqual(Money::make(100_000))
            ->costOfGoodsSold->toEqual(Money::make(40_000))
            ->netProfitBeforeTax->toEqual(Money::make(60_000))
            ->taxPaid->toEqual(Money::make(15_000))
            ->interestPaid->toEqual(Money::make(0))
            ->depreciationAmount->toEqual(Money::make(8_000))
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000))
            ->ownersSalaryAdjustments->toEqual(Money::make(30_000))
            ->dividends->toEqual(Money::make(5_000))

            ->and($aggregated->periods[2]->balanceSheet)
            ->cash->toEqual(Money::make(100_000))
            ->accountsReceivable->toEqual(Money::make(50_000))
            ->inventory->toEqual(Money::make(60_000))
            ->fixedAssets->toEqual(Money::make(40_000))
            ->totalAssets->toEqual(Money::make(75_000))
            ->totalCurrentAssets->toEqual(Money::make(70_000))
            ->accountsPayable->toEqual(Money::make(30_000))
            ->totalLiabilities->toEqual(Money::make(35_000))
            ->totalCurrentLiabilities->toEqual(Money::make(30_000))

            ->and($aggregated->periods[2]->lending)
            ->currentLoans->toEqual(Money::make(100_000))
            ->nonCurrentLoans->toEqual(Money::make(65_000));
    });

    it('can determine business value', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        expect(BusinessValueData::from($analysis))
            ->comments->toBe($analysis->business_value)
            ->canGenerateCommentary->toBeTrue()
            ->data->toHaveCount(4)
            ->data->where('year', '2024')->first()->indicativeValuation->toEqual(Money::make(1_063_544))
            ->data->where('year', '2023')->first()->indicativeValuation->toEqual(Money::make(1_063_544))
            ->data->where('year', '2022')->first()->indicativeValuation->toEqual(Money::make(1_063_544))
            // The financial scorecard factory state sets the ebitda_multiplier for 2021 to 5
            ->data->where('year', '2021')->first()->indicativeValuation->toEqual(Money::make(4_257_720))
            ->indicativeValuationAveEbitda->toEqual(Money::make(1_862_088));
    });

    it('orders business value in descending by year', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        expect(BusinessValueData::from($analysis))
            ->comments->toBe($analysis->business_value)
            ->data->toHaveCount(4)
            ->data->last()->year->toBe('2021')
            ->data->first()->year->toBe('2024');
    });

    it('respected earnings multiple set on financial analysis', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create([
                'earnings_multiple' => [
                    ['year' => '2024', 'ebitda_multiplier' => '2.9'],
                    ['year' => '2023', 'ebitda_multiplier' => '2.7'],
                    ['year' => '2022', 'ebitda_multiplier' => '2.5'],
                    ['year' => '2021', 'ebitda_multiplier' => '2.3'],
                ],
            ]);

        expect(BusinessValueData::from($analysis))
            ->comments->toBe($analysis->business_value)
            ->data->toHaveCount(4)
            ->data->where('year', '2024')->first()->indicativeValuation->toEqual(Money::make(3_084_277.60))
            ->data->where('year', '2023')->first()->indicativeValuation->toEqual(Money::make(2_871_568.80))
            ->data->where('year', '2022')->first()->indicativeValuation->toEqual(Money::make(2_658_860))
            ->data->where('year', '2021')->first()->indicativeValuation->toEqual(Money::make(1_958_551.20))
            ->indicativeValuationAveEbitda->toEqual(Money::make(2_643_314.40));
    });

    it('ignores the cash flow comparison for the first financial period', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        expect(CashFlowData::fromFinancialAnalysis($analysis, FinancialAnalysisData::fromScorecard($analysis->calculator->input)))
            ->canGenerateCommentary->toBeTrue()
            ->cashFlowData->toHaveCount(5)
            ->cashFlowData->last()->year->toBe('2020')
            ->cashFlowData->last()->cashReceivedFromCustomers->toBeNull()
            ->cashFlowData->last()->cashPaidToSuppliers->toBeNull()
            ->cashFlowData->last()->grossCashMargin->toBeNull()
            ->cashFlowData->last()->netCashProfit->toBeNull();
    });

    it('sets canGenerateCommentary to true for profitability with consecutive years', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        expect(ProfitabilityData::fromFinancialAnalysis($analysis, FinancialAnalysisData::fromScorecard($analysis->calculator->input)))
            ->canGenerateCommentary->toBeTrue();
    });

    it('sets canGenerateCommentary to true for funding and servicing with consecutive years', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        expect(FundingAndServicingData::fromFinancialAnalysis($analysis))
            ->canGenerateCommentary->toBeTrue();
    });

    it('sets canGenerateCommentary to false when only a single period exists', function () {
        $analysis = FinancialAnalysis::factory()
            ->for(Calculator::factory()->financialScorecard())
            ->create();

        $scorecard = $analysis->calculator->input;
        $scorecard->periods = Period::collect(
            $scorecard->periods->toCollection()->take(1),
            DataCollection::class,
        );
        $scorecard->numberOfPeriods = '1';
        $analysis->calculator->update(['input' => $scorecard]);
        $analysis->refresh();

        $financialAnalysisData = FinancialAnalysisData::fromScorecard($analysis->calculator->input);

        expect(ProfitabilityData::fromFinancialAnalysis($analysis, $financialAnalysisData))
            ->canGenerateCommentary->toBeFalse();

        expect(CashFlowData::fromFinancialAnalysis($analysis, $financialAnalysisData))
            ->canGenerateCommentary->toBeFalse();

        expect(FundingAndServicingData::fromFinancialAnalysis($analysis))
            ->canGenerateCommentary->toBeFalse();

        expect(BusinessValueData::from($analysis))
            ->canGenerateCommentary->toBeFalse();
    });

    it('maps the income expense adjustments from scorecard request', function () {
        $scorecard = Scorecard::fromRequest(new FinancialScorecardRequest([
            'businessName' => 'This is business test',
            'toYear' => '2024',
            'id' => '123',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
            'collectedIncomeExpenseAdjustments' => CollectedIncomeExpenseAdjustment::collect([
                [
                    'id' => 'income-adjustment-1',
                    'description' => 'my first income adjustment',
                    'periods' => [
                        [
                            'year' => '2025',
                            'amount' => '90',
                        ],
                        [
                            'year' => '2024',
                            'amount' => '10',
                        ],
                    ],
                ],
                [
                    'id' => 'income-adjustment-2',
                    'description' => 'my second income adjustment',
                    'periods' => [
                        [
                            'year' => '2025',
                            'amount' => '20',
                        ],
                        [
                            'year' => '2024',
                            'amount' => '10',
                        ],
                    ],
                ],
            ], DataCollection::class),
            'periods' => [period('2024', DataType::Interim)->toArray()],
        ]));

        $adjustment = $scorecard->collectedIncomeExpenseAdjustments->toCollection()->first();

        expect($adjustment)
            ->toBeInstanceOf(CollectedIncomeExpenseAdjustment::class)
            ->and($adjustment->id)->toBe('income-adjustment-1')
            ->and($adjustment->description)->toBe('my first income adjustment')
            ->and($adjustment->periods)->toHaveCount(2);

        expect($scorecard->periods->first())
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000));
    });

    it('calculates the total income expense with list of expense adjustments', function () {
        $period = Period::collect([
            period('2020', DataType::Interim),
            period('2021', DataType::Interim),
        ], DataCollection::class);

        expect(Period::fromRequest($period))
            ->toHaveCount(2)
            ->first()->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000))
            ->last()->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000));
    });

    it('calculates the total income expense in aggregate values', function () {
        $consolidatedGroup = new Scorecard(
            businessName: 'Consolidated Group',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'description',
            toYear: '2022',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(
                Period::collect([
                    period('2020'),
                    period('2021'),
                ], DataCollection::class)
            ),
        );

        $aggregateChild = new Scorecard(
            businessName: 'Aggregated Child',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'child description',
            toYear: '2023',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(Period::collect([
                period('2021'),
                period('2022', DataType::Finalised),
            ], DataCollection::class)),
        );

        expect($aggregated = $consolidatedGroup->aggregate($aggregateChild))
            ->numberOfPeriods->toBe('3')
            ->periods->toHaveCount(3)

            // 2020 aggregated data
            ->and($aggregated->periods[0])
            ->year->toBe('2020')
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000))

            // 2021 aggregated data
            ->and($aggregated->periods[1])
            ->year->toBe('2021')
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(60_000))

            // 2022 aggregated data
            ->and($aggregated->periods[2])
            ->year->toBe('2022')
            ->totalIncomeExpenseAdjustments->toEqual(Money::make(30_000));
    });

    it('computes totalOtherIncomeExpenseAdjustments correctly', function () {
        expect(periodCle2020())
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(20_000));

        expect(periodCle2021())
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(5_000));

        expect(period('2024'))
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(20_000));
    });

    it('can annualise other income expense adjustments', function () {
        $period = period('2024', DataType::Interim, '3');

        expect($period->annualise())
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(80_000));
    });

    it('calculates other income expense adjustments in aggregate', function () {
        $consolidatedGroup = new Scorecard(
            businessName: 'Consolidated Group',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'description',
            toYear: '2022',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(
                Period::collect([
                    period('2020'),
                    period('2021'),
                ], DataCollection::class)
            ),
        );

        $aggregateChild = new Scorecard(
            businessName: 'Aggregated Child',
            businessId: 'id',
            numberOfPeriods: '12',
            periodType: PeriodType::Financial,
            description: 'child description',
            toYear: '2023',
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: Period::fromRequest(Period::collect([
                period('2021'),
                period('2022', DataType::Finalised),
            ], DataCollection::class)),
        );

        expect($aggregated = $consolidatedGroup->aggregate($aggregateChild))
            ->numberOfPeriods->toBe('3')
            ->periods->toHaveCount(3)

            ->and($aggregated->periods[0])
            ->year->toBe('2020')
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(20_000))

            ->and($aggregated->periods[1])
            ->year->toBe('2021')
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(40_000))

            ->and($aggregated->periods[2])
            ->year->toBe('2022')
            ->totalOtherIncomeExpenseAdjustments->toEqual(Money::make(20_000));
    });

    it('maps other income expense adjustments from scorecard request', function () {
        $scorecard = Scorecard::fromRequest(new FinancialScorecardRequest([
            'businessName' => 'This is business test',
            'toYear' => '2024',
            'id' => '123',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
            'collectedIncomeExpenseAdjustments' => [],
            'collectedOtherIncomeExpenseAdjustments' => CollectedIncomeExpenseAdjustment::collect([
                [
                    'id' => 'other-adjustment-1',
                    'description' => 'my first other adjustment',
                    'periods' => [
                        [
                            'year' => '2025',
                            'amount' => '50',
                        ],
                        [
                            'year' => '2024',
                            'amount' => '30',
                        ],
                    ],
                ],
                [
                    'id' => 'other-adjustment-2',
                    'description' => 'my second other adjustment',
                    'periods' => [
                        [
                            'year' => '2025',
                            'amount' => '10',
                        ],
                        [
                            'year' => '2024',
                            'amount' => '20',
                        ],
                    ],
                ],
            ], DataCollection::class),
            'periods' => [period('2024', DataType::Interim)->toArray()],
        ]));

        $adjustment = $scorecard->collectedOtherIncomeExpenseAdjustments->toCollection()->first();

        expect($adjustment)
            ->toBeInstanceOf(CollectedIncomeExpenseAdjustment::class)
            ->and($adjustment->id)->toBe('other-adjustment-1')
            ->and($adjustment->description)->toBe('my first other adjustment')
            ->and($adjustment->periods)->toHaveCount(2);
    });
});

function periodCle2020(): Period
{
    return new Period(
        year: '2020',
        dataType: DataType::Draft,
        numberOfMonths: '12',
        operatingRevenue: Money::make(4_000_000),
        costOfGoodsSold: Money::make(950_000),
        netProfitBeforeTax: Money::make(670_000),
        taxPaid: Money::make(130_000),
        interestPaid: Money::make(80_000),
        depreciationAmount: Money::make(6_432),
        incomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'PAYG',
                'amount' => 50_000,
            ],
            [
                'id' => '2',
                'description' => 'Rent',
                'amount' => 30_000,
            ],
        ], DataCollection::class),
        otherIncomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'Other adjustment 1',
                'amount' => 5000,
            ],
            [
                'id' => '2',
                'description' => 'Other adjustment 2',
                'amount' => 15000,
            ],
        ], DataCollection::class),
        ownersSalaryAdjustments: Money::make(-150_000),
        dividends: Money::make(175_000),
        balanceSheet: new BalanceSheet(
            numberOfMonths: '12',
            cash: Money::make(62_300),
            accountsReceivable: Money::make(220_000),
            inventory: Money::make(100_000),
            fixedAssets: Money::make(130_000),
            totalAssets: Money::make(3_197_163),
            totalCurrentAssets: Money::make(650_000),
            accountsPayable: Money::make(134_500),
            totalLiabilities: Money::make(2_600_000),
            totalCurrentLiabilities: Money::make(236_566),
        ),
        lending: new Lending(
            currentLoans: Money::make(100_000),
            nonCurrentLoans: Money::make(1_800_000),
        )
    );
}

function periodCle2021(): Period
{
    return new Period(
        year: '2021',
        dataType: DataType::Draft,
        numberOfMonths: '12',
        operatingRevenue: Money::make(5_000_000),
        costOfGoodsSold: Money::make(1_475_000),
        netProfitBeforeTax: Money::make(780_000),
        taxPaid: Money::make(175_000),
        interestPaid: Money::make(82_000),
        depreciationAmount: Money::make(12_544),
        incomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'PAYG',
                'amount' => -10_000,
            ],
            [
                'id' => '2',
                'description' => 'Rent',
                'amount' => -13_000,
            ],
        ], DataCollection::class),
        otherIncomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'Other adjustment 1',
                'amount' => -3000,
            ],
            [
                'id' => '2',
                'description' => 'Other adjustment 2',
                'amount' => 8000,
            ],
        ], DataCollection::class),
        ownersSalaryAdjustments: Money::make(-150_000),
        dividends: Money::make(125_000),
        balanceSheet: new BalanceSheet(
            numberOfMonths: '12',
            cash: Money::make(56_338),
            accountsReceivable: Money::make(410_000),
            inventory: Money::make(230_000),
            fixedAssets: Money::make(45_000),
            totalAssets: Money::make(3_371_082),
            totalCurrentAssets: Money::make(800_000),
            accountsPayable: Money::make(275_000),
            totalLiabilities: Money::make(2_800_000),
            totalCurrentLiabilities: Money::make(425_000),
        ),
        lending: new Lending(
            currentLoans: Money::make(100_000),
            nonCurrentLoans: Money::make(30_000)
        )
    );
}

function period(
    string $year,
    DataType $dataType = DataType::Draft,
    string $numberOfMonths = '12',
    ?AnnualisationCommentary $annualisationCommentary = null,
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
        incomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'PAYG',
                'amount' => 10000,
            ],
            [
                'id' => '2',
                'description' => 'Rent',
                'amount' => 20000,
            ],
        ], DataCollection::class),
        otherIncomeExpenseAdjustments: IncomeExpenseAdjustment::collect([
            [
                'id' => '1',
                'description' => 'Other adjustment 1',
                'amount' => 5000,
            ],
            [
                'id' => '2',
                'description' => 'Other adjustment 2',
                'amount' => 15000,
            ],
        ], DataCollection::class),
        ownersSalaryAdjustments: Money::make(30_000),
        dividends: Money::make(5_000),
        balanceSheet: new BalanceSheet(
            numberOfMonths: '12',
            cash: Money::make(100_000),
            accountsReceivable: Money::make(50_000),
            inventory: Money::make(60_000),
            fixedAssets: Money::make(40_000),
            totalAssets: Money::make(75_000),
            totalCurrentAssets: Money::make(70_000),
            accountsPayable: Money::make(30_000),
            totalLiabilities: Money::make(35_000),
            totalCurrentLiabilities: Money::make(30_000),
        ),
        lending: new Lending(
            currentLoans: Money::make(100_000),
            nonCurrentLoans: Money::make(65_000),
        ),
        annualisationCommentary: $annualisationCommentary
    );
}
