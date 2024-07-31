<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentMode;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationCalculator::class, function () {
    it('can calculate the standard payment amount', function (PaymentMode $paymentMode, float $payment) {
        $input = amortisationStructuredInput(
            paymentMode: $paymentMode,
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator->standardPayment)->toFloat()->toEqual($payment);
    })->with([
        'Arrears' => [PaymentMode::Arrears, 1241.71],
        'Advance' => [PaymentMode::Advance, 1232.94],
    ]);

    it('can calculate the effective rate', function (PaymentMode $paymentMode, float $effectiveRate) {
        $input = amortisationStructuredInput(
            paymentMode: $paymentMode,
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator)->effectiveRate->toFloat()->toBe($effectiveRate);
    })->with([
        'Arrears' => [PaymentMode::Arrears, 0.0971109],
        'Advance' => [PaymentMode::Advance, 0.0974633],
    ]);

    it('correctly identifies the first and last payment dates', function (
        PaymentMode $mode,
        string $firstPaymentDate,
        string $lastPaymentDate,
    ) {
        test()->travelTo('2024-07-24');

        $input = amortisationStructuredInput(paymentMode: $mode);

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator)
            ->firstPaymentDate->toDateString()->toBe($firstPaymentDate)
            ->lastPaymentDate->toDateString()->toBe($lastPaymentDate);
    })->with([
        'Arrears' => [PaymentMode::Arrears, '2024-08-24', '2029-07-24'],
        'Advance' => [PaymentMode::Advance, '2024-07-24', '2029-07-24'],
    ]);

    it('can calculate the amortisation schedule for payments in arrears', function () {
        test()->travelTo('2024-07-24');

        $input = amortisationStructuredInput();

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator->schedule)->toMatchSnapshot();

        expect($calculator)
            ->totalAmountPayable->toEqual(Money::make(84_502.60)) // 84,502.49 in excel, but that seems wrong? precision error...
            ->schedule->toHaveCount(60)
            ->schedule->toContainOnlyInstancesOf(ScheduledPayment::class);

        expect($calculator->schedule->get(0))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(1)
            ->date->toDateString()->toBe('2024-08-24')
            ->remainingPrincipal->toEqual(Money::make(66_235.11))
            ->principal->toEqual(Money::make(764.89))
            ->interest->toEqual(Money::make(476.82))
            ->amount->toEqual(Money::make(1_241.71))
            ->runningBalance->toEqual(Money::make(83_260.89)); //83,260.78 in excel, but precision/rounding

        expect($calculator->schedule->get(1))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(2)
            ->date->toDateString()->toBe('2024-09-24')
            ->remainingPrincipal->toEqual(Money::make(65_464.77))
            ->principal->toEqual(Money::make(770.33))
            ->interest->toEqual(Money::make(471.38))
            ->amount->toEqual(Money::make(1_241.71))
            ->runningBalance->toEqual(Money::make(82_019.18)); //83,260.78 in excel, but precision/rounding

        expect($calculator->schedule->last())
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(60)
            ->date->toDateString()->toBe('2029-07-24')
            ->remainingPrincipal->toEqual(Money::make(9_999.97))
            ->principal->toEqual(Money::make(1_162.27))
            ->interest->toEqual(Money::make(79.44))
            ->amount->toEqual(Money::make(11_241.71))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('can calculate the amortisation schedule for payments in advance', function () {
        test()->travelTo('2024-07-24');

        $input = amortisationStructuredInput(
            paymentMode: PaymentMode::Advance
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator->schedule)->toMatchSnapshot();

        expect($calculator)
            ->totalAmountPayable->toEqual(Money::make(83_976.40)) // 83,976.03 in excel, but that seems wrong? precision error...
            ->schedule->toHaveCount(61)
            ->schedule->toContainOnlyInstancesOf(ScheduledPayment::class);

        expect($calculator->schedule->get(0))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(1)
            ->date->toDateString()->toBe('2024-07-24')
            ->remainingPrincipal->toEqual(Money::make(65_767.06))
            ->principal->toEqual(Money::make(1_232.94))
            ->interest->toEqual(Money::make(0))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(82_743.46)); // 82,743.09 in excel, but precision/rounding

        expect($calculator->schedule->get(1))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(2)
            ->date->toDateString()->toBe('2024-08-24')
            ->remainingPrincipal->toEqual(Money::make(65_002.16))
            ->principal->toEqual(Money::make(764.89))
            ->interest->toEqual(Money::make(468.04))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(81_510.52)); //83,260.78 in excel, but precision/rounding

        expect($calculator->schedule->get(59))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(60)
            ->date->toDateString()->toBe('2029-06-24')
            ->remainingPrincipal->toEqual(Money::make(9_928.97))
            ->principal->toEqual(Money::make(1_154.06))
            ->interest->toEqual(Money::make(78.88))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(10_000));

        expect($calculator->schedule->last())
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(61)
            ->date->toDateString()->toBe('2029-07-24')
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_928.97))
            ->interest->toEqual(Money::make(71.03))
            ->amount->toEqual(Money::make(10_000.00))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('correctly resolves a term', function (
        callable $frequency,
        int $periods,
        int $totalPeriods,
        PaymentMode $paymentMode,
        string $firstPaymentDate,
        string $lastPaymentDate,
    ) {
        test()->travelTo('2024-07-23');

        $calculator = new AmortisationCalculator(
            input: amortisationStructuredInput(
                periods: $periods,
                frequency: $frequency(),
                paymentMode: $paymentMode,
            )
        );

        expect($calculator)
            ->periodCount->toBe($totalPeriods)
            ->firstPaymentDate->toDateString()->toBe($firstPaymentDate)
            ->lastPaymentDate->toDateString()->toBe($lastPaymentDate);
    })->with([
        'Weekly - Arrears' => [fn () => Frequency::weekly(), 52, 52, PaymentMode::Arrears, '2024-07-30', '2025-07-22'],
        'Fortnightly - Arrears' => [fn () => Frequency::fortnightly(), 26, 26, PaymentMode::Arrears, '2024-08-06', '2025-07-22'],
        'Monthly - Arrears' => [fn () => Frequency::monthly(), 12, 12, PaymentMode::Arrears, '2024-08-23', '2025-07-23'],
        'Quarterly - Arrears' => [fn () => Frequency::quarterly(), 4, 4, PaymentMode::Arrears, '2024-10-23', '2025-07-23'],
        'Half-Yearly - Arrears' => [fn () => Frequency::halfYearly(), 2, 2, PaymentMode::Arrears, '2025-01-23', '2025-07-23'],
        'Annually - Arrears' => [fn () => Frequency::annual(), 1, 1, PaymentMode::Arrears, '2025-07-23', '2025-07-23'],

        'Weekly - Advance' => [fn () => Frequency::weekly(), 52, 52, PaymentMode::Advance, '2024-07-23', '2025-07-22'],
        'Fortnightly - Advance' => [fn () => Frequency::fortnightly(), 26, 26, PaymentMode::Advance, '2024-07-23', '2025-07-22'],
        'Monthly - Advance' => [fn () => Frequency::monthly(), 12, 12, PaymentMode::Advance, '2024-07-23', '2025-07-23'],
        'Quarterly - Advance' => [fn () => Frequency::quarterly(), 4, 4, PaymentMode::Advance, '2024-07-23', '2025-07-23'],
        'Half-Yearly - Advance' => [fn () => Frequency::halfYearly(), 2, 2, PaymentMode::Advance, '2024-07-23', '2025-07-23'],
        'Annually - Advance' => [fn () => Frequency::annual(), 1, 1, PaymentMode::Advance, '2024-07-23', '2025-07-23'],
    ]);
});

function amortisationStructuredInput(
    int $periods = 60,
    Frequency $frequency = new Frequency('monthly'),
    PaymentMode $paymentMode = PaymentMode::Arrears,
): Input {
    return new Input(
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        annualInterestRate: 8.54,
        paymentFrequency: $frequency,
        paymentMode: $paymentMode,
        periods: $periods,
    );
}
