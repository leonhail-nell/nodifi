<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Amortisation\Balanced\InAdvance;
use App\Calculators\StructuredPayments\Amortisation\Balanced\InArrears;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\BalancedAmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(BalancedAmortisationCalculator::class, function () {
    it('identifies a calculator with additional payments', function () {
        test()->travelTo('2024-08-01');

        expect(new AmortisationCalculator(
            input: balancedAmortisationInput(
                additionalPayments: collect([
                    new AdditionalPayment(
                        period: 5,
                        date: new CarbonImmutable('2024-12-01'),
                        amount: Money::make(2000),
                    ),
                ])
            )
        ))->hasAdditionalPayments()->toBeTrue();
    });

    it('identifies a calculator without additional payments', function () {
        test()->travelTo('2024-08-01');

        expect(new AmortisationCalculator(
            input: balancedAmortisationInput(
                additionalPayments: collect()
            )
        ))->hasAdditionalPayments()->toBeFalse();
    });

    it('can aggregate additional payments', function () {
        $input = balancedAmortisationInput(
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 15,
                    date: new CarbonImmutable('2025-11-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 15,
                    date: new CarbonImmutable('2025-11-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 30,
                    date: new CarbonImmutable('2027-02-01'),
                    amount: Money::make(5_000),
                ),
                new AdditionalPayment(
                    period: 30,
                    date: new CarbonImmutable('2027-02-01'),
                    amount: Money::make(3_000),
                ),
                new AdditionalPayment(
                    period: 45,
                    date: new CarbonImmutable('2028-05-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 45,
                    date: new CarbonImmutable('2028-05-01'),
                    amount: Money::make(3_000),
                ),
            ])
        );

        $calculator = new AmortisationCalculator(
            input: $input,
        );

        expect($calculator->additionalPayments)
            ->toHaveCount(3)
            ->get(0)->period->toBe(15)
            ->get(0)->date->toDateString()->toBe('2025-11-01')
            ->get(0)->amount->toEqual(Money::make(4_000))
            ->get(1)->period->toBe(30)
            ->get(1)->date->toDateString()->toBe('2027-02-01')
            ->get(1)->amount->toEqual(Money::make(8_000))
            ->get(2)->period->toBe(45)
            ->get(2)->date->toDateString()->toBe('2028-05-01')
            ->get(2)->amount->toEqual(Money::make(5_000));
    });

    it('can aggregates additional payments in advance', function () {
        test()->travelTo('2024-08-01');

        $input = balancedAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance(),
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2024-08-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 3,
                    date: new CarbonImmutable('2024-10-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 6,
                    date: new CarbonImmutable('2025-01-01'),
                    amount: Money::make(5_000),
                    plusRegularPayment: true
                ),
                new AdditionalPayment(
                    period: 9,
                    date: new CarbonImmutable('2025-04-01'),
                    amount: Money::make(2_000),
                ),
            ])
        );

        $calculator = new BalancedAmortisationCalculator(
            input: $input,
        );

        expect($calculator->balancedPayment)->toEqual(Money::make(1_079.52));

        expect($calculator->schedule)
            ->get(2)->amount->toEqual(Money::make(2_000))
            ->get(2)->runningBalance->toEqual(Money::make(77_453.12))
            ->get(5)->amount->toEqual(Money::make(6_079.52))
            ->get(5)->runningBalance->toEqual(Money::make(69_214.56))
            ->get(8)->amount->toEqual(Money::make(2_000))
            ->get(8)->runningBalance->toEqual(Money::make(65_055.52));
    });

    it('can aggregates additional payments in arrears', function () {
        test()->travelTo('2024-08-02');

        $input = balancedAmortisationInput(
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2024-08-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 3,
                    date: new CarbonImmutable('2024-10-01'),
                    amount: Money::make(2_000),
                ),
                new AdditionalPayment(
                    period: 6,
                    date: new CarbonImmutable('2025-01-01'),
                    amount: Money::make(5_000),
                    plusRegularPayment: true
                ),
                new AdditionalPayment(
                    period: 9,
                    date: new CarbonImmutable('2025-04-01'),
                    amount: Money::make(2_000),
                ),
            ])
        );

        $calculator = new BalancedAmortisationCalculator(
            input: $input,
        );

        expect($calculator->balancedPayment)->toEqual(Money::make(1_099.20));

        expect($calculator->schedule)
            ->get(2)->amount->toEqual(Money::make(2_000))
            ->get(2)->runningBalance->toEqual(Money::make(78_555.20))
            ->get(5)->amount->toEqual(Money::make(6_099.20))
            ->get(5)->runningBalance->toEqual(Money::make(70_257.60))
            ->get(8)->amount->toEqual(Money::make(2_000))
            ->get(8)->runningBalance->toEqual(Money::make(66_059.20));
    });

    it('uses the correct amortisation strategy for arrears payments', function () {
        test()->travelTo('2024-08-01');

        $input = balancedAmortisationInput(
            paymentTerm: PaymentTerm::inArrears(),
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 5,
                    date: new CarbonImmutable('2025-01-01'),
                    amount: Money::make(2000),
                ),
            ])
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InArrears::class);
    });

    it('uses the correct amortisation strategy for advance payments', function () {
        test()->travelTo('2024-08-01');

        $input = balancedAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance(),
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 5,
                    date: new CarbonImmutable('2024-12-01'),
                    amount: Money::make(2000),
                ),
            ])
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InAdvance::class);
    });
});

function balancedAmortisationInput(
    int $periods = 60,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
    Collection $additionalPayments = new Collection,
): Input {
    return new Input(
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        annualInterestRate: 8.54,
        paymentFrequency: PaymentFrequency::Monthly,
        paymentTerm: $paymentTerm,
        periods: $periods,
        additionalPayments: $additionalPayments,
    );
}
