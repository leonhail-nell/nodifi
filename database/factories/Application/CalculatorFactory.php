<?php

namespace Database\Factories\Application;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Data\FiscalQuarter;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Acquisition;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Development;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\DevelopmentCosts;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualCost;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\PropertyData;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Input\FixedPayment;
use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;

/**
 * @extends Factory<Calculator>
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
                fiscalQuarters: FiscalQuarter::collect([
                    new FiscalQuarter(
                        endDate: CarbonImmutable::parse('2023-06-30'),
                        totalSalesExGst: Money::make(1_000_000),
                        gstOnSales: Money::make(100_000),
                        totalPurchasesExGst: Money::make(100_000),
                        gstOnPurchases: Money::make(10_000),
                        adjustments: Money::make(1_000),
                        salariesAndWages: Money::make(250_000),
                    ),
                ], DataCollection::class)
            ),
            'data_source' => DataSource::All,
        ];
    }

    public function financialScorecard(): static
    {
        return $this->state([
            'type' => CalculatorType::FinancialScorecard,
            'input' => Scorecard::from([
                'businessName' => $this->faker->company(),
                'businessId' => $this->faker->uuid(),
                'description' => 'something maybe an abn?',
                'toYear' => '2024',
                'numberOfPeriods' => '4',
                'periodType' => PeriodType::Financial->value,
                'collectedIncomeExpenseAdjustments' => [
                    [
                        'id' => 'income-adjustment-1',
                        'description' => 'my first income adjustment',
                        'periods' => [
                            [
                                'year' => '2020',
                                'amount' => '-230',
                            ],
                            [
                                'year' => '2021',
                                'amount' => '-230',
                            ],
                            [
                                'year' => '2022',
                                'amount' => '-230',
                            ],
                            [
                                'year' => '2023',
                                'amount' => '-230',
                            ],
                            [
                                'year' => '2024',
                                'amount' => '-230',
                            ],
                        ],
                    ],
                ],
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
                        'incomeExpenseAdjustments' => [
                            [
                                'id' => 'income-adjustment-1',
                                'description' => 'my first income adjustment',
                                'amount' => -23_000,
                            ],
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
                        'incomeExpenseAdjustments' => [
                            [
                                'id' => 'income-adjustment-1',
                                'description' => 'my first income adjustment',
                                'amount' => -23_000,
                            ],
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
                        'incomeExpenseAdjustments' => [
                            [
                                'id' => 'income-adjustment-1',
                                'description' => 'my first income adjustment',
                                'amount' => -23_000,
                            ],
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
                        'incomeExpenseAdjustments' => [
                            [
                                'id' => 'income-adjustment-1',
                                'description' => 'my first income adjustment',
                                'amount' => -23_000,
                            ],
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
                        'incomeExpenseAdjustments' => [
                            [
                                'id' => 'income-adjustment-1',
                                'description' => 'my first income adjustment',
                                'amount' => -23_000,
                            ],
                        ],
                    ],
                ],
            ]),
            'data_source' => DataSource::All->value,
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

    public function propertyDevelopmentFundingWorksheet(): static
    {
        $fixedCost = new IndividualCost(
            totalCost: Money::make(100000),
            contributions: Money::make(25000),
        );

        return $this->state([
            'type' => CalculatorType::PropertyDevelopmentFundingWorksheet,
            'input' => new Input(
                calculatorName: 'Property Worksheet',
                address: '123 Fake Street',
                description: 'A summary of Smith Scaffolding property investments.',
                sellingPercentage: 13,
                totalPresales: Money::make(50000),
                properties: PropertyData::collect([
                    new PropertyData(
                        index: 0,
                        typeOfProperty: 'Apartment',
                        units: '3',
                        unitValue: Money::make(200000)
                    ),
                    new PropertyData(
                        index: 3,
                        typeOfProperty: 'House',
                        units: '1',
                        unitValue: Money::make(1000000)
                    ),
                ], DataCollection::class),
                developmentCosts: new DevelopmentCosts(
                    acquisition: new Acquisition(
                        landValuation: $fixedCost,
                        acquisitionCosts: $fixedCost,
                        approvalCosts: $fixedCost,
                        otherCosts: $fixedCost,
                    ),
                    development: new Development(
                        constructionCosts: $fixedCost,
                        contingency: $fixedCost,
                        councilFees: $fixedCost,
                        statutoryCosts: $fixedCost,
                        consultants: $fixedCost,
                        strataCosts: $fixedCost,
                        managementFees: $fixedCost,
                        marketing: $fixedCost,
                        sellingCosts: $fixedCost,
                        financingCosts: $fixedCost,
                        openSpaceFees: $fixedCost,
                    ),
                    gst: $fixedCost,
                    capitalisedInterest: $fixedCost,
                )),
            'data_source' => null,
        ]);
    }

    public function amortisation(
        ?CarbonInterface $estimatedSettlementDate = null,
        string $purchaseAmount = '65000.00',
        string $term = '60',
        ?FixedPayment $balloon = null,
    ): static {
        return $this->state([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => new AmortisationFormData(
                name: 'Amortisation Calculator',
                type: ProductType::ChattelMortgageSSA,
                estimatedSettlementDate: $estimatedSettlementDate ?: Date::today(),
                purchaseAmountExGst: '59090.91',
                isGstExempt: false,
                purchaseAmount: $purchaseAmount,
                cashDeposit: '0.00',
                tradeInAmount: '0.00',
                payoutAmount: '0.00',
                financedPolicies: '0.00',
                isCarLoan: false,
                lctApplies: false,
                fuelEfficient: false,
                gstFreeAmount: '0.00',
                paymentTerms: PaymentTerm::inArrears(),
                loanReason: 'Testing',
                term: $term,
                paymentFrequency: PaymentFrequency::Monthly,
                wholesaleRate: '8.54',
                balloon: $balloon ?: new FixedPayment(method: FinancialMethod::Dollar, amount: '10000.00', percentage: '0'),
                originationFee: '0.00',
                originationFeeFinanced: false,
                lenderRebate: '0.00',
                establishmentFee: '0.00',
                establishmentFeeFinanced: false,
                riskFee: '0.00',
                riskFeeFinanced: false,
                ppsrFee: '0.00',
                ppsrFeeFinanced: false,
                otherBankFees: '0.00',
                otherBankFeesFinanced: false,
                monthlyFee: '0.00',
                brokerage: new FixedPayment(method: FinancialMethod::Dollar, amount: '2000.00', percentage: '0'),
                itcApplies: false,
                structuredPayments: [],
                regularRepaymentAdjustment: '0.00',
                notes: '',
                lender: null,
                otherLenderName: null,
                repaymentType: RepaymentType::PrincipalAndInterest,
                gstOnProperty: '0.00',
                stampDuty: '0.00',
            ),
            'data_source' => null,
        ]);
    }

    public function balancedAmortisation(): static
    {
        return $this->state([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => new AmortisationFormData(
                name: 'Amortisation Calculator',
                type: ProductType::ChattelMortgageSSA,
                estimatedSettlementDate: Date::today(),
                purchaseAmountExGst: '59090.91',
                isGstExempt: false,
                purchaseAmount: '65000.00',
                cashDeposit: '0.00',
                tradeInAmount: '0.00',
                payoutAmount: '0.00',
                financedPolicies: '0.00',
                isCarLoan: false,
                lctApplies: false,
                fuelEfficient: false,
                gstFreeAmount: '0.00',
                paymentTerms: PaymentTerm::inArrears(),
                loanReason: 'Testing',
                term: '60',
                paymentFrequency: PaymentFrequency::Monthly,
                wholesaleRate: '8.54',
                balloon: new FixedPayment(method: FinancialMethod::Dollar, amount: '10000.00', percentage: '0'),
                originationFee: '0.00',
                originationFeeFinanced: false,
                lenderRebate: '0.00',
                establishmentFee: '0.00',
                establishmentFeeFinanced: false,
                riskFee: '0.00',
                riskFeeFinanced: false,
                ppsrFee: '0.00',
                ppsrFeeFinanced: false,
                otherBankFees: '0.00',
                otherBankFeesFinanced: false,
                monthlyFee: '0.00',
                brokerage: new FixedPayment(method: FinancialMethod::Dollar, amount: '2000.00', percentage: '0'),
                itcApplies: false,
                structuredPayments: [
                    ScheduledPayment::fromArray([
                        'period' => 1,
                        'date' => Date::today(),
                        'paymentAmount' => '2000.00',
                        'plusRegularPayment' => false,
                    ]),
                    ScheduledPayment::fromArray([
                        'period' => 25,
                        'date' => Date::today()->addMonths(25),
                        'paymentAmount' => '2000.00',
                        'plusRegularPayment' => false,
                    ]),
                    ScheduledPayment::fromArray([
                        'period' => 36,
                        'date' => Date::today()->addMonths(36),
                        'paymentAmount' => '1500.00',
                        'plusRegularPayment' => false,
                    ]),
                ],
                regularRepaymentAdjustment: '0.00',
                notes: 'These are some notes',
            ),
            'data_source' => null,
        ]);
    }
}
