<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

beforeEach(fn () => test()->travelTo('2024-10-01'));

describe('Final payment without structured payments', function () {
    it('handles without balloon in arrears', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inArrears(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(0),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(60)
            ->effectiveRate->toFloat()->toBe(0.0983855)
            ->effectiveRatePerPeriod->toFloat()->toBe(0.0081987922988855)
            ->standardPayment->toEqual(Money::make(1_375.90))
            ->balancedPayment->toEqual(Money::make(1_375.90));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_364.73))
            ->interest->toEqual(Money::make(11.17))
            ->amount->toEqual(Money::make(1_375.90))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles without balloon in advance', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(0),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(60)
            ->effectiveRate->toFloat()->toBe(0.0988666)
            ->effectiveRatePerPeriod->toFloat()->toBe(0.0082388836511195)
            ->standardPayment->toEqual(Money::make(1_366.18))
            ->balancedPayment->toEqual(Money::make(1_366.18));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_355.06))
            ->interest->toEqual(Money::make(11.12))
            ->amount->toEqual(Money::make(1_366.18))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles with balloon in arrears', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inArrears(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(10_000),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
            )
        );

        expect($calculator)
            ->effectiveRate->toFloat()->toBe(0.0971109)
            ->effectiveRatePerPeriod->toFloat()->toBe(0.0080925745345146)
            ->standardPayment->toEqual(Money::make(1_241.71))
            ->balancedPayment->toEqual(Money::make(1_241.71));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0.00))
            ->principal->toEqual(Money::make(11_151.50))
            ->interest->toEqual(Money::make(90.21))
            ->amount->toEqual(Money::make(11_241.71))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles with balloon in advance', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(10_000),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(61)
            ->effectiveRate->toFloat()->toBe(0.0974633)
            ->effectiveRatePerPeriod->toFloat()->toBe(0.0081219423253256)
            ->standardPayment->toEqual(Money::make(1_232.94))
            ->balancedPayment->toEqual(Money::make(1_232.94));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_919.41))
            ->interest->toEqual(Money::make(80.59))
            ->amount->toEqual(Money::make(10_000.00))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles with balloon in advance for overflow month', function () {
        test()->travelTo('2024-10-31');

        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 6.9,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(11_880),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(1_584.00),
                fundingAmount: Money::make(39_600),
                financedFees: Money::make(531.82),
                itcApplicable: true,
            )
        );

        expect($calculator->schedule)->toHaveCount(61);

        expect($calculator)
            ->schedule->toHaveCount(61)
            ->effectiveRate->toFloat()->toBe(0.0830691)
            ->effectiveRatePerPeriod->toFloat()->toBe(0.0069224265073292)
            ->standardPayment->toEqual(Money::make(654.71))
            ->balancedPayment->toEqual(Money::make(654.71));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(11_798.36))
            ->interest->toEqual(Money::make(81.64))
            ->amount->toEqual(Money::make(11_880.00))
            ->runningBalance->toEqual(Money::make(0));
    });
});

describe('Final payment with structured payments', function () {
    it('handles without balloon in arrears', function () {
        test()->travelTo('2024-09-27 16:02:00');

        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Structured,
                periods: 60,
                paymentTerm: PaymentTerm::inArrears(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(0),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
                additionalPayments: collect([
                    new AdditionalPayment(4, Date::parse('2025-01-27'), Money::make(5_000.00), true),
                ]),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(60)
            ->effectiveRate->toFloat()->toBe(0.0992678)
            ->standardPayment->toEqual(Money::make(1_375.90))
            ->balancedPayment->toEqual(Money::make(1_276.10));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_265.54))
            ->interest->toEqual(Money::make(10.56))
            ->amount->toEqual(Money::make(1_276.10))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles without balloon in advance', function () {
        test()->travelTo('2024-09-27 16:02:00');

        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Structured,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(0),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
                additionalPayments: collect([
                    new AdditionalPayment(4, Date::parse('2025-01-27'), Money::make(5_000.00), true),
                ]),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(60)
            ->effectiveRate->toFloat()->toBe(0.0998215)
            ->standardPayment->toEqual(Money::make(1_366.18))
            ->balancedPayment->toEqual(Money::make(1_266.37));

        expect($calculator->schedule->last())
            ->period->toBe(60)
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_255.91))
            ->interest->toEqual(Money::make(10.46))
            ->amount->toEqual(Money::make(1_266.37))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles with balloon in arrears', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Structured,
                periods: 60,
                paymentTerm: PaymentTerm::inArrears(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(10_000),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
                additionalPayments: collect([
                    new AdditionalPayment(4, Date::parse('2025-01-27'), Money::make(5_000.00), true),
                ]),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(60)
            ->effectiveRate->toFloat()->toBe(0.0978227)
            ->standardPayment->toEqual(Money::make(1_241.71))
            ->balancedPayment->toEqual(Money::make(1_141.90));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0.00))
            ->principal->toEqual(Money::make(11_051.78))
            ->interest->toEqual(Money::make(90.12))
            ->amount->toEqual(Money::make(11_141.90))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('handles with balloon in advance', function () {
        $calculator = AmortisationCalculator::fromInput(
            new Input(
                type: AmortisationCalculatorType::ChattelMortgageSSA,
                annualInterestRate: 8.54,
                balloonPercentage: 0.00,
                brokeragePercentage: 0.00,
                settlementDate: Date::today(),
                paymentFrequency: PaymentFrequency::Structured,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(10_000),
                brokerageMethod: FinancialMethod::Dollar,
                brokerageAmount: Money::make(2_000),
                fundingAmount: Money::make(65_000),
                additionalPayments: collect([
                    new AdditionalPayment(4, Date::parse('2025-01-27'), Money::make(5_000.00), true),
                ]),
            )
        );

        expect($calculator)
            ->schedule->toHaveCount(61)
            ->effectiveRate->toFloat()->toBe(0.0982233)
            ->standardPayment->toEqual(Money::make(1_232.94))
            ->balancedPayment->toEqual(Money::make(1_133.12));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_918.88))
            ->interest->toEqual(Money::make(81.12))
            ->amount->toEqual(Money::make(10_000.00))
            ->runningBalance->toEqual(Money::make(0));
    });
});
