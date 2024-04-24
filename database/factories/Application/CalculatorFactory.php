<?php

namespace Database\Factories\Application;

use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Data\Bas\FiscalQuarter;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecard\Data\Scorecard;
use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Calculators\FinancialScorecard\Enums\PeriodType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\Calculator>
 */
class CalculatorFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'type' => CalculatorType::BusinessActivityStatement,
            'application_id' => Application::factory(),
            'input' => new BasCalculatorInput(
                name: 'Happy Hogan',
                description: "This is a test of the ship's navigation computer.",
                fiscalQuarters: FiscalQuarter::collection([
                    new FiscalQuarter(
                        endDate: CarbonImmutable::parse('2023-06-30'),
                        totalSalesExGst: Money::make(1_000_000),
                        gstOnSales: Money::make(100_000),
                        totalPurchasesExGst: Money::make(100_000),
                        gstOnPurchases: Money::make(10_000),
                        adjustments: Money::make(1_000),
                        salariesAndWages: Money::make(250_000),
                    ),
                ])
            ),
        ];
    }

    public function financialScorecard(): static
    {
        return $this->state([
            'type' => CalculatorType::FinancialScorecard,
            'input' => Scorecard::from([
                'businessName' => $this->faker->company(),
                'businessId' => 'something maybe an abn?',
                'description' => 'something maybe an abn?',
                'toYear' => '2024',
                'numberOfPeriods' => '2',
                'periodType' => PeriodType::Financial->value,
                'periods' => [
                    [
                        'year' => '2020',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 45_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                    [
                        'year' => '2021',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 45_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                    [
                        'year' => '2022',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 4_000_000,
                        'costOfGoodsSold' => 2_475_000,
                        'netProfitBeforeTax' => 980_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 84_000,
                        'depreciationAmount' => 22_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 65_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                    [
                        'year' => '2023',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 4_000_000,
                        'costOfGoodsSold' => 2_475_000,
                        'netProfitBeforeTax' => 980_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 84_000,
                        'depreciationAmount' => 22_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 65_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                    [
                        'year' => '2024',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 4_000_000,
                        'costOfGoodsSold' => 2_475_000,
                        'netProfitBeforeTax' => 980_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 84_000,
                        'depreciationAmount' => 22_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 65_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                ],
            ]),
        ]);
    }

    public function withAggregateChildren(int $count = 1): static
    {
        return $this->afterCreating(function (Calculator $calculator) use ($count) {
            $calculator->update([
                'aggregate_children' => $calculator->application->calculators()->saveMany(
                    Calculator::factory()
                        ->times($count)
                        ->financialScorecard()
                        ->for($calculator->application)
                        ->make()
                )->pluck('id')->values(),
            ]);
        });
    }
}
