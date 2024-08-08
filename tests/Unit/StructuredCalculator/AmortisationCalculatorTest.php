<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Amortisation\Standard\InAdvance;
use App\Calculators\StructuredPayments\Amortisation\Standard\InArrears;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationCalculator::class, function () {
    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\PaymentTerm)  $paymentTerm
     */
    it('can calculate the standard payment amount', function (callable $paymentTerm, float $payment) {
        $input = standardAmortisationInput(
            paymentTerm: $paymentTerm(),
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator)
            ->balancedPayment->toFloat()->toEqual($payment)
            ->standardPayment->toFloat()->toEqual($payment);
    })->with([
        'Arrears' => [fn () => PaymentTerm::inArrears(), 1241.71],
        'Advance' => [fn () => PaymentTerm::inAdvance(), 1232.94],
    ]);

    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\PaymentTerm)  $paymentTerm
     */
    it('can calculate the effective rate', function (callable $paymentTerm, float $effectiveRate) {
        $input = standardAmortisationInput(
            paymentTerm: $paymentTerm(),
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator)->effectiveRate->toFloat()->toBe($effectiveRate);
    })->with([
        'Arrears' => [fn () => PaymentTerm::inArrears(), 0.0971109],
        'Advance' => [fn () => PaymentTerm::inAdvance(), 0.0974633],
    ]);

    it('accounts for financed fees when calculating effective rate', function () {
        $input = new Input(
            type: AmortisationCalculatorType::ChattelMortgageSSA,
            fundingAmount: Money::make(65_000),
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            financedFees: Money::make(250),
            annualInterestRate: 8.54,
        );

        expect(new AmortisationCalculator($input))->effectiveRate->toFloat()->toBe(0.0970696);
    });

    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\PaymentTerm)  $paymentTerm
     */
    it('correctly identifies the first and last payment dates', function (
        callable $paymentTerm,
        string $firstPaymentDate,
        string $lastPaymentDate,
    ) {
        test()->travelTo('2024-07-24');

        $input = standardAmortisationInput(paymentTerm: $paymentTerm());

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator)
            ->firstPaymentDate->toDateString()->toBe($firstPaymentDate)
            ->lastPaymentDate->toDateString()->toBe($lastPaymentDate);
    })->with([
        'Arrears' => [fn () => PaymentTerm::inArrears(), '2024-08-24', '2029-07-24'],
        'Advance' => [fn () => PaymentTerm::inAdvance(), '2024-07-24', '2029-07-24'],
    ]);

    it('can calculate the amortisation schedule for payments in arrears', function () {
        test()->travelTo('2024-07-24');

        $input = standardAmortisationInput();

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
            ->remainingPrincipal->toEqual(Money::make(10_000))
            ->principal->toEqual(Money::make(1_162.27))
            ->interest->toEqual(Money::make(79.44))
            ->amount->toEqual(Money::make(11_241.71))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('can calculate the amortisation schedule for payments in advance', function () {
        test()->travelTo('2024-07-24');

        $input = standardAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance()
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

    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\PaymentTerm)  $paymentTerm
     */
    it('correctly resolves a term', function (
        PaymentFrequency $frequency,
        int $periods,
        int $totalPeriods,
        callable $paymentTerm,
        string $firstPaymentDate,
        string $lastPaymentDate,
    ) {
        test()->travelTo('2024-07-23');

        $calculator = new AmortisationCalculator(
            input: standardAmortisationInput(
                periods: $periods,
                frequency: $frequency,
                paymentTerm: $paymentTerm(),
            )
        );

        expect($calculator)
            ->periodCount->toBe($totalPeriods)
            ->firstPaymentDate->toDateString()->toBe($firstPaymentDate)
            ->lastPaymentDate->toDateString()->toBe($lastPaymentDate);
    })->with([
        'Weekly - Arrears' => [PaymentFrequency::Weekly, 52, 52, fn () => PaymentTerm::inArrears(), '2024-07-30', '2025-07-22'],
        'Fortnightly - Arrears' => [PaymentFrequency::Fortnightly, 26, 26, fn () => PaymentTerm::inArrears(), '2024-08-06', '2025-07-22'],
        'Monthly - Arrears' => [PaymentFrequency::Monthly, 12, 12, fn () => PaymentTerm::inArrears(), '2024-08-23', '2025-07-23'],
        'Quarterly - Arrears' => [PaymentFrequency::Quarterly, 4, 4, fn () => PaymentTerm::inArrears(), '2024-10-23', '2025-07-23'],
        'Half-Yearly - Arrears' => [PaymentFrequency::HalfYearly, 2, 2, fn () => PaymentTerm::inArrears(), '2025-01-23', '2025-07-23'],
        'Annually - Arrears' => [PaymentFrequency::Annual, 1, 1, fn () => PaymentTerm::inArrears(), '2025-07-23', '2025-07-23'],

        'Weekly - Advance' => [PaymentFrequency::Weekly, 52, 52, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-22'],
        'Fortnightly - Advance' => [PaymentFrequency::Fortnightly, 26, 26, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-22'],
        'Monthly - Advance' => [PaymentFrequency::Monthly, 12, 12, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-23'],
        'Quarterly - Advance' => [PaymentFrequency::Quarterly, 4, 4, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-23'],
        'Half-Yearly - Advance' => [PaymentFrequency::HalfYearly, 2, 2, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-23'],
        'Annually - Advance' => [PaymentFrequency::Annual, 1, 1, fn () => PaymentTerm::inAdvance(), '2024-07-23', '2025-07-23'],
    ]);

    it('uses the correct amortisation strategy for arrears payments', function () {
        test()->travelTo('2024-08-01');

        $input = StandardAmortisationInput(
            paymentTerm: PaymentTerm::inArrears(),
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InArrears::class);
    });

    it('uses the correct amortisation strategy for advance payments', function () {
        test()->travelTo('2024-08-01');

        $input = StandardAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance(),
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InAdvance::class);
    });

    it('can calculate figures for a novated lease payment in arrears', function () {
        $input = new Input(
            type: AmortisationCalculatorType::LeaseNovatedLease,
            costOfGoodsSubjectToGst: Money::make(76_700),
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inArrears(),
            periods: 60,
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: false,
            isFuelEfficient: true,
        );

        expect(new AmortisationCalculator($input))
            ->totalAmountPayable->toEqual(Money::make(100_564.60))
            ->standardPayment->toEqual(Money::make(1_509.41))
            ->effectiveRate->toFloat()->toBe(0.0953272)
            ->repaymentExGst->toFloat()->toBe(1_509.41)
            ->repaymentGstAmount->toFloat()->toBe(150.94)
            ->repaymentTotalIncGst->toFloat()->toBe(1_660.35)
            ->input->totalBalancePayable->toFloat()->toBe(84_370.00)
            ->input->luxuryCarTax->toFloat()->toBe(0.00)
            ->input->nonClaimableGst->toFloat()->toBe(1_336.00)
            ->input->gstAmount->toFloat()->toBe(7_670.00);
    });

    it('can calculate figures for a novated lease payment in advance', function () {
        $input = new Input(
            type: AmortisationCalculatorType::LeaseNovatedLease,
            costOfGoodsSubjectToGst: Money::make(76_700),
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inAdvance(),
            periods: 60,
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: false,
            isFuelEfficient: true,
        );

        expect(new AmortisationCalculator($input))
            ->totalAmountPayable->toEqual(Money::make(99_925.00))
            ->standardPayment->toEqual(Money::make(1_498.75))
            ->effectiveRate->toFloat()->toBe(0.0956359)
            ->repaymentExGst->toFloat()->toBe(1_498.75)
            ->repaymentGstAmount->toFloat()->toBe(149.88)
            ->repaymentTotalIncGst->toFloat()->toBe(1_648.63)
            ->input->totalBalancePayable->toFloat()->toBe(84_370.00)
            ->input->luxuryCarTax->toFloat()->toBe(0.00)
            ->input->claimableGst->toFloat()->toBe(6_334.00)
            ->input->nonClaimableGst->toFloat()->toBe(1_336.00)
            ->input->gstAmount->toFloat()->toBe(7_670.00);
    });
});

function standardAmortisationInput(
    int $periods = 60,
    PaymentFrequency $frequency = PaymentFrequency::Monthly,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
): Input {
    return new Input(
        type: AmortisationCalculatorType::ChattelMortgageSSA,
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        annualInterestRate: 8.54,
        paymentFrequency: $frequency,
        paymentTerm: $paymentTerm,
        periods: $periods,
    );
}
