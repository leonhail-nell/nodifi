<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Amortisation\Balanced\InAdvance;
use App\Calculators\StructuredPayments\Amortisation\Balanced\InArrears;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\BalancedAmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe('resovles calculator from input', function () {
    it('resolves balanced amortisation calculator', function () {
        expect(
            AmortisationCalculator::fromInput(balancedAmortisationInput(
                additionalPayments: collect([
                    new AdditionalPayment(period: 1, date: Date::today(), amount: Money::make(2_000)),
                ])
            )),
        )->toBeInstanceOf(BalancedAmortisationCalculator::class);
    });
});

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

    it('includes regular payment when aggregating when any of the payments include regular payment', function () {
        test()->travelTo('2024-08-07');

        $input = balancedAmortisationInput(
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2025-09-07'),
                    amount: Money::make(2_000),
                    plusRegularPayment: true,
                ),
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2025-09-07'),
                    amount: Money::make(2_000),
                    plusRegularPayment: false,
                ),
            ])
        );

        $calculator = new AmortisationCalculator(
            input: $input,
        );

        expect($calculator->additionalPayments)
            ->toHaveCount(1)
            ->get(0)->period->toBe(1)
            ->get(0)->date->toDateString()->toBe('2025-09-07')
            ->get(0)->amount->toEqual(Money::make(4_000))
            ->get(0)->plusRegularPayment->toBeTrue();
    });

    it('excludes regular payment when aggregating when all of the payments exclude regular payment', function () {
        test()->travelTo('2024-08-07');

        $input = balancedAmortisationInput(
            additionalPayments: collect([
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2025-09-07'),
                    amount: Money::make(2_000),
                    plusRegularPayment: false,
                ),
                new AdditionalPayment(
                    period: 1,
                    date: new CarbonImmutable('2025-09-07'),
                    amount: Money::make(2_000),
                    plusRegularPayment: false,
                ),
            ])
        );

        $calculator = new AmortisationCalculator(
            input: $input,
        );

        expect($calculator->additionalPayments)
            ->toHaveCount(1)
            ->get(0)->period->toBe(1)
            ->get(0)->date->toDateString()->toBe('2025-09-07')
            ->get(0)->amount->toEqual(Money::make(4_000))
            ->get(0)->plusRegularPayment->toBeFalse();
    });

    it('can calculate additional payments in advance', function () {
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
            ->get(0)->amount->toEqual(Money::make(2_000))
            ->get(0)->runningBalance->toEqual(Money::make(80_532.64))
            ->get(2)->amount->toEqual(Money::make(2_000))
            ->get(2)->runningBalance->toEqual(Money::make(77_453.12))
            ->get(5)->amount->toEqual(Money::make(6_079.52))
            ->get(5)->runningBalance->toEqual(Money::make(69_214.56))
            ->get(8)->amount->toEqual(Money::make(2_000))
            ->get(8)->runningBalance->toEqual(Money::make(65_055.52));
    });

    it('calculates additional payments in arrears', function () {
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

        expect($calculator->balancedPayment)->toEqual(Money::make(1_088.86));

        expect($calculator->schedule)
            ->get(0)->amount->toEqual(Money::make(2_000))
            ->get(0)->runningBalance->toEqual(Money::make(81_065.02))
            ->get(2)->amount->toEqual(Money::make(2_000))
            ->get(2)->runningBalance->toEqual(Money::make(77_976.16))
            ->get(5)->amount->toEqual(Money::make(6_088.86))
            ->get(5)->runningBalance->toEqual(Money::make(69_709.58))
            ->get(8)->amount->toEqual(Money::make(2_000))
            ->get(8)->runningBalance->toEqual(Money::make(65_531.86));
    });

    it('supports zero dollar additional payments', function () {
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
                    amount: Money::make(0),
                ),
                new AdditionalPayment(
                    period: 6,
                    date: new CarbonImmutable('2025-01-01'),
                    amount: Money::make(0),
                    plusRegularPayment: true
                ),
                new AdditionalPayment(
                    period: 9,
                    date: new CarbonImmutable('2025-04-01'),
                    amount: Money::make(2_000),
                    plusRegularPayment: true
                ),
            ])
        );

        $calculator = new BalancedAmortisationCalculator(
            input: $input,
        );

        expect($calculator)
            ->totalAmountPayable->toEqual(Money::make(82_531.67))
            ->balancedPayment->toEqual(Money::make(1_202.31));

        expect($calculator->schedule)
            ->get(0)->amount->toEqual(Money::make(2_000))
            ->get(0)->runningBalance->toEqual(Money::make(80_531.67))
            ->get(2)->amount->toEqual(Money::make(0))
            ->get(2)->runningBalance->toEqual(Money::make(79_329.36))
            ->get(5)->amount->toEqual(Money::make(1_202.31))
            ->get(5)->runningBalance->toEqual(Money::make(75_722.43))
            ->get(8)->amount->toEqual(Money::make(3_202.31))
            ->get(8)->runningBalance->toEqual(Money::make(70_115.50));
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

    it('does not factor additional payments into effective rate calculation', function () {
        expect(AmortisationCalculator::fromInput(balancedAmortisationInput()))
            ->effectiveRate->toFloat()->toBe(0.0971109);

        expect(
            AmortisationCalculator::fromInput(balancedAmortisationInput(
                additionalPayments: collect([
                    new AdditionalPayment(period: 1, date: Date::today(), amount: Money::make(2_000)),
                ])
            )),
        )->effectiveRate->toFloat()->toBe(0.0972301);
    });

    it('uses explicit balanced payment when provided', function () {
        expect(new BalancedAmortisationCalculator(balancedAmortisationInput(
            additionalPayments: collect([
                new AdditionalPayment(1, today()->addMonth(), Money::make(2_000)),
                new AdditionalPayment(3, today()->addMonths(3), Money::make(2_000), true),
            ])
        ), $payment = Money::make(1_184.89)))->balancedPayment->toEqual($payment);
    });
});

function balancedAmortisationInput(
    int $periods = 60,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
    Collection $additionalPayments = new Collection(),
): Input {
    return new Input(
        type: AmortisationCalculatorType::ChattelMortgageSSA,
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
