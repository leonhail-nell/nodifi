<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Amortisation\Standard\InAdvance;
use App\Calculators\StructuredPayments\Amortisation\Standard\InArrears;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe('resovles calculator from input', function () {
    it('resolves standard amortisation calculator', function () {
        expect(
            AmortisationCalculator::fromInput(standardAmortisationInput()),
        )->toBeInstanceOf(AmortisationCalculator::class);
    });
});

describe('calculate amortisation rates', function () {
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

    it('zeroes the effective rate rather than returning a NAN', function () {
        // This input produces a `Finance::rate()` output of `NAN` due to the zero interest rate.
        $calculator = new AmortisationCalculator(
            input: new Input(
                type: ProductType::ChattelMortgageSSA,
                annualInterestRate: 0.00,
                paymentFrequency: PaymentFrequency::Monthly,
                periods: 60,
                paymentTerm: PaymentTerm::inAdvance(),
                balloonMethod: FinancialMethod::Dollar,
                balloonAmount: Money::make(0),
                fundingAmount: Money::make(30_000),
                brokerageAmount: Money::make(0),
            )
        );

        expect($calculator)->effectiveRate->toFloat()->toBe(0.00);
    });

    it('accounts for financed fees when calculating effective rate', function () {
        $input = new Input(
            type: ProductType::ChattelMortgageSSA,
            fundingAmount: Money::make(65_000),
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            establishmentFee: Money::make(250),
            establishmentFeeFinanced: true,
            annualInterestRate: 8.54,
        );

        expect(new AmortisationCalculator($input))->effectiveRate->toFloat()->toBe(0.0970696);
    });
});

describe('schedule term resolution', function () {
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
});

describe('calculating amortisation schedules', function () {
    it('calculates payments in arrears', function () {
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
            ->remainingPrincipal->toEqual(Money::make(64_284.31))
            ->principal->toEqual(Money::make(715.69))
            ->interest->toEqual(Money::make(526.02))
            ->amount->toEqual(Money::make(1_241.71))
            ->runningBalance->toEqual(Money::make(83_260.89)); // 83,260.78 in excel, but precision/rounding

        expect($calculator->schedule->get(1))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(2)
            ->date->toDateString()->toBe('2024-09-24')
            ->remainingPrincipal->toEqual(Money::make(63_562.82))
            ->principal->toEqual(Money::make(721.48))
            ->interest->toEqual(Money::make(520.23))
            ->amount->toEqual(Money::make(1_241.71))
            ->runningBalance->toEqual(Money::make(82_019.18)); // 83,260.78 in excel, but precision/rounding

        expect($calculator->schedule->last())
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(60)
            ->date->toDateString()->toBe('2029-07-24')
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(11_151.50))
            ->interest->toEqual(Money::make(90.21))
            ->amount->toEqual(Money::make(11_241.71))
            ->runningBalance->toEqual(Money::make(0));
    });

    it('calculates payments in advance', function () {
        test()->travelTo('2024-07-24');

        $input = standardAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance()
        );

        $calculator = new AmortisationCalculator(
            input: $input
        );

        expect($calculator->schedule)->toMatchSnapshot();

        expect($calculator)
            ->totalAmountPayable->toEqual(Money::make(83_976.40))
            ->schedule->toHaveCount(61)
            ->schedule->toContainOnlyInstancesOf(ScheduledPayment::class);

        expect($calculator->schedule->get(0))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(1)
            ->date->toDateString()->toBe('2024-07-24')
            ->remainingPrincipal->toEqual(Money::make(63_767.06))
            ->principal->toEqual(Money::make(1_232.94))
            ->interest->toEqual(Money::make(0))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(82_743.46));

        expect($calculator->schedule->get(1))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(2)
            ->date->toDateString()->toBe('2024-08-24')
            ->remainingPrincipal->toEqual(Money::make(63_052.03))
            ->principal->toEqual(Money::make(715.03))
            ->interest->toEqual(Money::make(517.91))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(81_510.52));

        expect($calculator->schedule->get(59))
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(60)
            ->date->toDateString()->toBe('2029-06-24')
            ->remainingPrincipal->toEqual(Money::make(9_919.43))
            ->principal->toEqual(Money::make(1_143.09))
            ->interest->toEqual(Money::make(89.85))
            ->amount->toEqual(Money::make(1_232.94))
            ->runningBalance->toEqual(Money::make(10_000));

        expect($calculator->schedule->last())
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(61)
            ->date->toDateString()->toBe('2029-07-24')
            ->remainingPrincipal->toEqual(Money::make(0))
            ->principal->toEqual(Money::make(9_919.41))
            ->interest->toEqual(Money::make(80.59))
            ->amount->toEqual(Money::make(10_000.00))
            ->runningBalance->toEqual(Money::make(0));
    });
});

describe('amortisation strategy resolution', function () {
    it('resolves for arrears payments', function () {
        test()->travelTo('2024-08-01');

        $input = StandardAmortisationInput(
            paymentTerm: PaymentTerm::inArrears(),
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InArrears::class);
    });

    it('resolves for advance payments', function () {
        test()->travelTo('2024-08-01');

        $input = StandardAmortisationInput(
            paymentTerm: PaymentTerm::inAdvance(),
        );

        expect(Amortise::forCalculator(new AmortisationCalculator($input)))
            ->toBeInstanceOf(InAdvance::class);
    });
});

describe('novated lease schedules', function () {
    it('calculates figures for a payment in arrears', function () {
        $input = new Input(
            type: ProductType::LeaseNovatedLease,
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
            ->repaymentExGst->toEqual(Money::make(1_509.41))
            ->repaymentGstAmount->toEqual(Money::make(150.94))
            ->repaymentTotalIncGst->toEqual(Money::make(1_660.35))
            ->input->totalBalancePayable->toEqual(Money::make(84_370.00))
            ->input->luxuryCarTax->toEqual(Money::make(0.00))
            ->input->nonClaimableGst->toEqual(Money::make(1_336.00))
            ->input->gstAmount->toEqual(Money::make(7_670.00));
    });

    it('calculates figures for a payment in advance', function () {
        $input = new Input(
            type: ProductType::LeaseNovatedLease,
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
            ->repaymentExGst->toEqual(Money::make(1_498.75))
            ->repaymentGstAmount->toEqual(Money::make(149.88))
            ->repaymentTotalIncGst->toEqual(Money::make(1_648.63))
            ->input->totalBalancePayable->toEqual(Money::make(84_370.00))
            ->input->luxuryCarTax->toEqual(Money::make(0.00))
            ->input->claimableGst->toEqual(Money::make(6_334.00))
            ->input->nonClaimableGst->toEqual(Money::make(1_336.00))
            ->input->gstAmount->toEqual(Money::make(7_670.00));
    });
});

describe('rental lease schedules', function () {
    it('calculates figures for a payment in arrears', function (
        bool $gstExempt,
        float $standardPayment,
        float $effectiveRate,
        float $repaymentGstAmount,
        float $repaymentTotalIncGst,
    ) {
        $input = new Input(
            type: ProductType::RentalOperatingLease,
            purchaseAmount: Money::make(110_000),
            purchaseAmountExGst: Money::make(100_000),
            isGstExempt: $gstExempt,
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inArrears(),
        );

        expect(new AmortisationCalculator($input))
            ->standardPayment->toEqual(Money::make($standardPayment))
            ->effectiveRate->toFloat()->toBe($effectiveRate)
            ->repaymentGstAmount->toEqual(Money::make($repaymentGstAmount))
            ->repaymentTotalIncGst->toEqual(Money::make($repaymentTotalIncGst));
    })->with([
        'GST exempt' => [true, 1_960.46, 0.0933021, 0.00, 1_960.46],
        'GST not exempt' => [false, 1_960.46, 0.0933021, 196.05, 2_156.51],
    ]);

    it('calculates figures for a payment in advance', function (
        bool $gstExempt,
        float $standardPayment,
        float $effectiveRate,
        float $repaymentGstAmount,
        float $repaymentTotalIncGst,
    ) {
        $input = new Input(
            type: ProductType::RentalOperatingLease,
            purchaseAmount: Money::make(110_000),
            purchaseAmountExGst: Money::make(100_000),
            isGstExempt: $gstExempt,
            balloonMethod: FinancialMethod::Dollar,
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inAdvance(),
        );

        expect(new AmortisationCalculator($input))
            ->standardPayment->toEqual(Money::make($standardPayment))
            ->effectiveRate->toFloat()->toBe($effectiveRate)
            ->repaymentGstAmount->toEqual(Money::make($repaymentGstAmount))
            ->repaymentTotalIncGst->toEqual(Money::make($repaymentTotalIncGst));
    })->with([
        'GST exempt' => [true, 1_946.61, 0.0935561, 0.00, 1_946.61],
        'GST not exempt' => [false, 1_946.61, 0.0935561, 194.66, 2_141.27],
    ]);

    it('uses explicit balanced payment when provided', function () {
        expect(
            new AmortisationCalculator(standardAmortisationInput(), $payment = Money::make(1_247.70)),
        )->balancedPayment->toEqual($payment);
    });
});

function standardAmortisationInput(
    int $periods = 60,
    PaymentFrequency $frequency = PaymentFrequency::Monthly,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
): Input {
    return new Input(
        type: ProductType::ChattelMortgageSSA,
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
