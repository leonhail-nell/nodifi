<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Input\FixedPayment;
use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enablement\Enums\BrokerageMethod;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps values from a loan', function () {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => ProductType::InsurancePremiumFunding,
        'actual_required_loan_amount' => 100_000,
        'actual_lender_id' => ($lender = Lender::factory()->create())->id,
        'other_lender_name' => 'other lender',
        'actual_lender_reference' => 'loan reference',
        'actual_term_months' => 123,
        'actual_term_payments' => 456,
        'actual_balloon' => 111,
        'balloon_percentage' => 12,
        'balloon_method' => FinancialMethod::Dollar,
        'actual_customer_rate' => 5.6,
        'actual_base_rate' => 7.2,
        'actual_broker_commission_inc_gst' => 222,
        'brokerage_method' => FinancialMethod::Dollar,
        'brokerage_gst_method' => GstMethod::IncGst,
        'brokerage_percentage' => 1.2,
        'actual_payment_frequency' => Frequency::fortnightly()->value,
        'actual_payment_terms' => PaymentTerm::inAdvance()->value,
        'actual_monthly_payments' => 333,
        'actual_account_fee' => 444,
        'sale_type' => SaleType::dealer()->value,
        'actual_broker_fee' => 555,
        'origination_fee_financed' => true,
        'actual_lender_rebate' => 666,
        'actual_bank_fees' => 777,
        'bank_fees_financed' => true,
        'actual_risk_fee' => 888,
        'risk_fee_financed' => false,
        'actual_ppsr_fee' => 999,
        'ppsr_fee_financed' => true,
        'actual_other_bank_fees' => 1111,
        'other_bank_fees_financed' => false,
        'personal_loan_reason' => PersonalLoanReason::debtConsolidation()->value,
        'submission_comments' => 'lender notes',
        'is_gst_exempt' => true,
        'gst_free_amount' => new Money(2222),
        'is_car_loan' => true,
        'lct_applies' => false,
        'is_fuel_efficient' => true,
    ]);

    expect(UpdateLoanDetailsData::fromApplication($loan->application))
        ->productType->toBe(ProductType::InsurancePremiumFunding)
        ->lender->id->toBe($lender->id)
        ->otherLender->toBe('other lender')
        ->loanReference->toBe('loan reference')
        ->lenderNotes->toBe('lender notes')
        ->personalLoanReason->toBe(PersonalLoanReason::debtConsolidation())
        ->requiredLoanAmount->toFloat()->toBe(100_000.0)
        ->paymentTerm->toBe(456)
        ->balloon->amount->toFloat()->toBe(111.0)
        ->baseRate->toBe(7.2)
        ->loanRate->toBe(5.6)
        ->brokerageAmountIncGst->toFloat()->toBe(222.0)
        ->brokerageAmountExGst->toFloat()->toBe(201.82)
        ->brokeragePercentageExGst->toFloat()->toBe(0.2)
        ->paymentFrequency->toBe(Frequency::fortnightly())
        ->paymentTerms->toBe(PaymentTerm::inAdvance())
        ->monthlyAccountFees->toFloat()->toBe(444.0)
        ->saleType->toBe(SaleType::dealer())
        ->isGstExempt->toBeTrue()
        ->gstFreeAmount->toFloat()->toBe(2222.0)
        ->isCarLoan->toBeTrue()
        ->lctApplies->toBeFalse()
        ->isFuelEfficient->toBeTrue()
        ->establishmentFee->toFloat()->toBe(777.0)
        ->establishmentFeeFinanced->toBeTrue()
        ->riskFee->toFloat()->toBe(888.0)
        ->riskFeeFinanced->toBeFalse()
        ->ppsrFee->toFloat()->toBe(999.0)
        ->ppsrFeeFinanced->toBeTrue()
        ->otherBankFees->toFloat()->toBe(1111.0)
        ->otherBankFeesFinanced->toBeFalse()
        ->originationFee->toFloat()->toBe(555.0)
        ->originationFeeFinanced->toBeTrue()
        ->lenderRebate->toFloat()->toBe(666.0);
});

it('maps values from a loan calculator', function () {
    Date::setTestNow('2024-01-01');

    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $calculator = Calculator::factory()
        ->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => new AmortisationFormData(
                name: 'Amortisation Calculator',
                type: ProductType::ChattelMortgageSSA,
                estimatedSettlementDate: Date::today()->subMonths(5),
                purchaseAmountExGst: '59090.91',
                isGstExempt: true,
                purchaseAmount: '65000.00',
                cashDeposit: '0.00',
                tradeInAmount: '0.00',
                payoutAmount: '0.00',
                financedPolicies: '0.00',
                isCarLoan: true,
                lctApplies: false,
                fuelEfficient: true,
                gstFreeAmount: '2323.23',
                paymentTerms: PaymentTerm::inArrears(),
                loanReason: PersonalLoanReason::funeralExpenses()->value,
                term: '111',
                paymentFrequency: PaymentFrequency::Weekly,
                wholesaleRate: '8.54',
                balloon: new FixedPayment(method: FinancialMethod::Dollar, amount: '10000.00', percentage: '0'),
                originationFee: '666.66',
                originationFeeFinanced: true,
                lenderRebate: '1212.12',
                establishmentFee: '333.33',
                establishmentFeeFinanced: true,
                riskFee: '555.55',
                riskFeeFinanced: true,
                ppsrFee: '444.44',
                ppsrFeeFinanced: false,
                otherBankFees: '777.77',
                otherBankFeesFinanced: false,
                monthlyFee: '222.22',
                brokerage: new FixedPayment(method: FinancialMethod::Dollar, amount: '2000.00', percentage: '0'),
                itcApplies: true,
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
                        'plusRegularPayment' => true,
                    ]),
                    ScheduledPayment::fromArray([
                        'period' => 36,
                        'date' => Date::today()->addMonths(36),
                        'paymentAmount' => '1500.00',
                        'plusRegularPayment' => false,
                    ]),
                ],
                regularRepaymentAdjustment: '100.00',
                notes: 'These are some notes',
                lender: null,
                otherLenderName: null,
                repaymentType: RepaymentType::PrincipalAndInterest,
                gstOnProperty: '0.00',
                stampDuty: '0.00',
            ),
            'data_source' => null,
        ]);

    expect(UpdateLoanDetailsData::fromApplication($application)
        ->mergeWithLoanCalculator($calculator, app(CalculateStructuredPayments::class))
    )
        ->productType->toBe(ProductType::ChattelMortgageSSA)
        ->requiredLoanAmount->toFloat()->toBe(65000.0)
        ->paymentTerm->toBe(111)
        ->balloon->method->toBe(FinancialMethod::Dollar)
        ->balloon->percentage->toFloat()->toBe(0.1502505)
        ->balloon->amount->toFloat()->toBe(10000.0)
        ->brokerageMethod->toBe(BrokerageMethod::ExGstDollar)
        ->brokerageAmountExGst->toFloat()->toBe(2_000.00)
        ->brokerageAmountIncGst->toFloat()->toBe(2_200.00)
        ->brokeragePercentageExGst->toFloat()->toBe(0.0)
        ->baseRate->toBe(8.54)
        ->loanRate->toBe(11.14)
        ->itcApplies->toBeTrue()
        ->paymentFrequency->value->toBe(Frequency::weekly()->value)
        ->paymentTerms->value->toBe(PaymentTerm::inArrears()->value)
        ->regularRepayment->toFloat()->toBe(100.0)
        ->isRegularRepaymentAdjusted->toBeTrue()
        ->monthlyAccountFees->toFloat()->toBe(222.22)
        ->personalLoanReason->value->toBe(PersonalLoanReason::funeralExpenses()->value)
        ->establishmentFeeFinanced->toBeTrue()
        ->establishmentFee->toFloat()->toBe(333.33)
        ->ppsrFeeFinanced->toBeFalse()
        ->ppsrFee->toFloat()->toBe(444.44)
        ->riskFeeFinanced->toBeTrue()
        ->riskFee->toFloat()->toBe(555.55)
        ->originationFeeFinanced->toBeTrue()
        ->originationFee->toFloat()->toBe(666.66)
        ->otherBankFeesFinanced->toBeFalse()
        ->lenderRebate->toFloat()->toBe(1212.12)
        ->settlementDate->toEqual(Date::today()->subMonths(5))
        ->isGstExempt->toBeTrue()
        ->gstFreeAmount->toFloat()->toBe(2323.23)
        ->isCarLoan->toBeTrue()
        ->lctApplies->toBeFalse()
        ->isFuelEfficient->toBeTrue()
        ->repaymentType->toBe(RepaymentType::PrincipalAndInterest)
        ->scheduledPayments->toHaveCount(3)
        ->scheduledPayments->get(0)->period->toBe(1)
        ->scheduledPayments->get(0)->date->toEqual(Date::today())
        ->scheduledPayments->get(0)->paymentAmount->toFloat()->toBe(2000.0)
        ->scheduledPayments->get(0)->plusRegularPayment->toBeFalse()
        ->scheduledPayments->get(1)->period->toBe(25)
        ->scheduledPayments->get(1)->date->toEqual(Date::today()->addMonths(25))
        ->scheduledPayments->get(1)->paymentAmount->toFloat()->toBe(2000.0)
        ->scheduledPayments->get(1)->plusRegularPayment->toBeTrue()
        ->scheduledPayments->get(2)->period->toBe(36)
        ->scheduledPayments->get(2)->date->toEqual(Date::today()->addMonths(36))
        ->scheduledPayments->get(2)->paymentAmount->toFloat()->toBe(1500.0)
        ->scheduledPayments->get(2)->plusRegularPayment->toBeFalse();
});

it('maps repayment type from a loan calculator for investment commercial property', function () {
    Date::setTestNow('2024-01-01');

    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $calculator = Calculator::factory()
        ->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => new AmortisationFormData(
                name: 'Amortisation Calculator',
                type: ProductType::InvestmentCommercialProperty,
                estimatedSettlementDate: Date::today(),
                purchaseAmountExGst: '500000.00',
                isGstExempt: false,
                purchaseAmount: '550000.00',
                cashDeposit: '0.00',
                tradeInAmount: '0.00',
                payoutAmount: '0.00',
                financedPolicies: '0.00',
                isCarLoan: false,
                lctApplies: false,
                fuelEfficient: false,
                gstFreeAmount: '0.00',
                paymentTerms: PaymentTerm::inArrears(),
                loanReason: '',
                term: '360',
                paymentFrequency: PaymentFrequency::Monthly,
                wholesaleRate: '6.50',
                balloon: new FixedPayment(method: FinancialMethod::Dollar, amount: '0.00', percentage: '0'),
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
                brokerage: new FixedPayment(method: FinancialMethod::Dollar, amount: '0.00', percentage: '0'),
                itcApplies: false,
                structuredPayments: [],
                regularRepaymentAdjustment: '0.00',
                notes: '',
                lender: null,
                otherLenderName: null,
                repaymentType: RepaymentType::InterestOnly,
                gstOnProperty: '0.00',
                stampDuty: '0.00',
            ),
            'data_source' => null,
        ]);

    expect(UpdateLoanDetailsData::fromApplication($application)
        ->mergeWithLoanCalculator($calculator, app(CalculateStructuredPayments::class))
    )
        ->productType->toBe(ProductType::InvestmentCommercialProperty)
        ->repaymentType->toBe(RepaymentType::InterestOnly);
});

it('rejects calculators that are not a loan calculator', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $calculator = Calculator::factory()
        ->financialScorecard()
        ->create();

    UpdateLoanDetailsData::fromApplication($application)
        ->mergeWithLoanCalculator($calculator, app(CalculateStructuredPayments::class));
})->throws(InvalidArgumentException::class, 'Invalid calculator type `Financial Scorecard`.');

it('maps values from a loan with some amortisation output', function (
    bool $isRegularRepaymentAdjusted,
    bool $isEffectiveRateAdjusted,
    float $expectedRegularRepayment,
    float $expectedLoanRate,
) {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => ProductType::InsurancePremiumFunding,
        'actual_required_loan_amount' => 100_000,
        'actual_lender_id' => (Lender::factory()->create())->id,
        'other_lender_name' => 'other lender',
        'actual_lender_reference' => 'loan reference',
        'actual_term_months' => 123,
        'actual_term_payments' => 456,
        'actual_balloon' => 111,
        'balloon_percentage' => 12,
        'balloon_method' => FinancialMethod::Dollar,
        'actual_customer_rate' => 5.6,
        'actual_base_rate' => 7.2,
        'actual_broker_commission_inc_gst' => 222,
        'brokerage_method' => FinancialMethod::Dollar,
        'brokerage_gst_method' => GstMethod::IncGst,
        'brokerage_percentage' => 1.2,
        'actual_payment_frequency' => Frequency::fortnightly()->value,
        'actual_payment_terms' => PaymentTerm::inAdvance()->value,
        'actual_monthly_payments' => 333,
        'actual_account_fee' => 444,
        'sale_type' => SaleType::dealer()->value,
        'actual_broker_fee' => 555,
        'origination_fee_financed' => true,
        'actual_lender_rebate' => 666,
        'actual_bank_fees' => 777,
        'bank_fees_financed' => true,
        'actual_risk_fee' => 888,
        'risk_fee_financed' => false,
        'actual_ppsr_fee' => 999,
        'ppsr_fee_financed' => true,
        'actual_other_bank_fees' => 1111,
        'other_bank_fees_financed' => false,
        'personal_loan_reason' => PersonalLoanReason::debtConsolidation()->value,
        'submission_comments' => 'lender notes',
        'is_gst_exempt' => true,
        'gst_free_amount' => new Money(2222),
        'is_car_loan' => true,
        'lct_applies' => false,
        'is_fuel_efficient' => true,

        'regular_repayment' => 1_000.00,
        'is_regular_repayment_adjusted' => $isRegularRepaymentAdjusted,
        'is_effective_rate_adjusted' => $isEffectiveRateAdjusted,
    ]);

    expect(UpdateLoanDetailsData::fromApplicationWithAmortisation($loan->application, app(CalculateStructuredPayments::class)))
        ->regularRepayment->toFloat()->toBe($expectedRegularRepayment)
        ->loanRate->toBe($expectedLoanRate);
})->with([
    'regular repayment adjusted' => [true, false, 1_000.00, 7.23],
    'effective rate adjusted' => [false, true, 394.99, 5.6],
    'both adjusted' => [true, true, 1_000.00, 5.6],
    'neither adjusted' => [false, false, 394.99, 7.23],
]);
