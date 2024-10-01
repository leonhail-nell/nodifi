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
            ->standardPayment->toEqual(Money::make(1_375.90))
            ->balancedPayment->toEqual(Money::make(1_375.90));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_366.19))
            ->interest->toEqual(Money::make(9.71))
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
            ->standardPayment->toEqual(Money::make(1_366.18))
            ->balancedPayment->toEqual(Money::make(1_366.18));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_356.53))
            ->interest->toEqual(Money::make(9.65))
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
            ->standardPayment->toEqual(Money::make(1_241.71))
            ->balancedPayment->toEqual(Money::make(1_241.71));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(10_000.00))
            ->principal->toEqual(Money::make(1_162.23))
            ->interest->toEqual(Money::make(79.48))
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

        expect($calculator->schedule)->toHaveCount(61);

        expect($calculator)
            ->schedule->toHaveCount(61)
            ->effectiveRate->toFloat()->toBe(0.0974633)
            ->standardPayment->toEqual(Money::make(1_232.94))
            ->balancedPayment->toEqual(Money::make(1_232.94));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_929.34))
            ->interest->toEqual(Money::make(70.66))
            ->amount->toEqual(Money::make(10_000.00))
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
            ->effectiveRate->toFloat()->toBe(0.0983855)
            ->standardPayment->toEqual(Money::make(1_375.90))
            ->balancedPayment->toEqual(Money::make(1_276.10));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_266.64))
            ->interest->toEqual(Money::make(9.46))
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
            ->effectiveRate->toFloat()->toBe(0.0988666)
            ->standardPayment->toEqual(Money::make(1_366.18))
            ->balancedPayment->toEqual(Money::make(1_266.37));

        expect($calculator->schedule->last())
            ->period->toBe(60)
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(1_257.48))
            ->interest->toEqual(Money::make(8.85))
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
            ->effectiveRate->toFloat()->toBe(0.0971109)
            ->standardPayment->toEqual(Money::make(1_241.71))
            ->balancedPayment->toEqual(Money::make(1_141.90));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(10_000.00))
            ->principal->toEqual(Money::make(1_063.34))
            ->interest->toEqual(Money::make(78.56))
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
            ->effectiveRate->toFloat()->toBe(0.0974633)
            ->standardPayment->toEqual(Money::make(1_232.94))
            ->balancedPayment->toEqual(Money::make(1_133.12));

        expect($calculator->schedule->last())
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_929.34))
            ->interest->toEqual(Money::make(70.66))
            ->amount->toEqual(Money::make(10_000.00))
            ->runningBalance->toEqual(Money::make(0));
    });
});
