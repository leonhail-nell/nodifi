<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\BalancedAmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\GoalSeekEffectiveRate;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

beforeEach(fn () => test()->travelTo('2024-10-21'));

describe(GoalSeekEffectiveRate::class, function () {
    it('calculates effective rate for schedule without balloon in arrears', function () {
        // This is because I am far too lazy to hydrate a 60-payment calculator by hand.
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

        expect($calculator)->balancedPayment->toEqual(Money::make(1_276.10));

        [, $rate] = (new GoalSeekEffectiveRate())($calculator, BigDecimal::of(0.0983855));

        expect($rate->toFloat())->toBe(0.0992678);
    });

    it('calculates effective rate for schedule without balloon in advance', function () {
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

        expect($calculator)->balancedPayment->toEqual(Money::make(1_266.37));

        [, $rate] = (new GoalSeekEffectiveRate())($calculator, BigDecimal::of(0.0983855));

        expect($rate->toFloat())->toBe(0.0998224);
    });

    it('calculates effective rate for schedule with balloon in arrears', function () {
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

        expect($calculator)->balancedPayment->toEqual(Money::make(1_141.90));

        [, $rate] = (new GoalSeekEffectiveRate())($calculator, BigDecimal::of(0.0983855));

        expect($rate->toFloat())->toBe(0.0978229);
    });

    it('calculates effective rate for schedule with balloon in advance', function () {
        $calculator = new BalancedAmortisationCalculator(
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
            ),
        );

        expect($calculator)->balancedPayment->toFloat()->toBe(1_133.12);

        [, $rate] = (new GoalSeekEffectiveRate())($calculator, BigDecimal::of(0.0983855));

        expect($rate->toFloat())->toBe(0.0982237);
    });
});
