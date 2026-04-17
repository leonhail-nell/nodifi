<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Amortisation\InterestOnly;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\Exceptions\InvalidInputException;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator', 'InterestOnly');

function interestOnlyInput(
    int $periods = 60,
    PaymentFrequency $frequency = PaymentFrequency::Monthly,
    float $annualInterestRate = 8.54,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
): Input {
    return new Input(
        type: ProductType::InvestmentCommercialProperty,
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(0),
        brokerageAmount: Money::make(2_000),
        annualInterestRate: $annualInterestRate,
        paymentFrequency: $frequency,
        paymentTerm: $paymentTerm,
        periods: $periods,
        repaymentType: RepaymentType::InterestOnly,
    );
}

dataset('payment terms', [
    'Arrears' => [fn () => PaymentTerm::inArrears()],
    'Advance' => [fn () => PaymentTerm::inAdvance()],
]);

it('resolves the amortisation calculator for interest only', function () {
    expect(AmortisationCalculator::fromInput(interestOnlyInput()))
        ->toBeInstanceOf(AmortisationCalculator::class);
});

it('resolves the interest only amortise strategy', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2026-01-01');

    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));

    expect(Amortise::forCalculator($calculator))
        ->toBeInstanceOf(InterestOnly::class);
})->with('payment terms');

it('throws when interest only is used with an unsupported product type', function () {
    new AmortisationCalculator(new Input(
        type: ProductType::ChattelMortgageSSA,
        fundingAmount: Money::make(65_000),
        annualInterestRate: 8.54,
        repaymentType: RepaymentType::InterestOnly,
    ));
})->throws(InvalidInputException::class, 'Interest only is not supported for product type `chattel-mortgage-ssa`.');

it('throws when balloon is set on an interest only loan', function () {
    new AmortisationCalculator(new Input(
        type: ProductType::InvestmentCommercialProperty,
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(10_000),
        annualInterestRate: 8.54,
        repaymentType: RepaymentType::InterestOnly,
    ));
})->throws(InvalidInputException::class, 'Interest only loans do not support balloon payments.');

it('throws when structured payments are set on an interest only loan', function () {
    new AmortisationCalculator(new Input(
        type: ProductType::InvestmentCommercialProperty,
        fundingAmount: Money::make(65_000),
        annualInterestRate: 8.54,
        additionalPayments: collect([
            new AdditionalPayment(
                period: 3,
                date: now(),
                amount: Money::make(5_000),
                plusRegularPayment: true,
            ),
        ]),
        repaymentType: RepaymentType::InterestOnly,
    ));
})->throws(InvalidInputException::class, 'Interest only loans do not support structured payments.');

it('calculates the standard payment as interest only', function (PaymentTerm $paymentTerm) {
    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));

    expect($calculator)
        ->standardPayment->toFloat()->toBeGreaterThan(0)
        ->balancedPayment->toEqual($calculator->standardPayment);
})->with('payment terms');

it('calculates the effective rate equal to the nominal rate', function (PaymentTerm $paymentTerm) {
    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));

    expect($calculator)
        ->effectiveRatePerPeriod->toFloat()->toBe($calculator->input->interestRatePerPeriod->toFloat())
        ->effectiveRate->toFloat()->toBe(
            $calculator->input->interestRatePerPeriod
                ->multipliedBy($calculator->input->paymentFrequency->annualMultiplier())
                ->toScale(7, RoundingMode::HALF_EVEN)
                ->toFloat()
        );
})->with('payment terms');

it('includes the principal in the total amount payable', function (PaymentTerm $paymentTerm) {
    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));

    $expectedTotal = $calculator->balancedPayment
        ->multipliedBy($calculator->periodCount)
        ->plus($calculator->input->totalFinancedAmount);

    expect($calculator)->totalAmountPayable->toEqual($expectedTotal);
})->with('payment terms');

it('generates a schedule with zero principal payments until the final period', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));

    expect($calculator->schedule)
        ->toHaveCount(60)
        ->toContainOnlyInstancesOf(ScheduledPayment::class);

    $calculator->schedule->slice(0, -1)->each(function (ScheduledPayment $payment) use ($calculator) {
        expect($payment)
            ->principal->toEqual(Money::make(0))
            ->remainingPrincipal->toEqual($calculator->input->totalFinancedAmount);
    });
})->with('payment terms');

it('repays the full principal as a balloon payment in the final period', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));
    $lastPayment = $calculator->schedule->last();
    $principal = $calculator->input->totalFinancedAmount;
    $interest = $calculator->input->totalFinancedAmount->multipliedBy(
        $calculator->input->interestRatePerPeriod
    );

    expect($lastPayment)
        ->principal->toEqual($principal)
        ->remainingPrincipal->toEqual(Money::make(0))
        ->interest->toEqual($interest)
        ->amount->toEqual($principal->add($interest));
})->with('payment terms');

it('decreases the running balance from total amount payable each period', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));
    $totalAmountPayable = $calculator->totalAmountPayable;
    $interest = $calculator->input->totalFinancedAmount->multipliedBy(
        $calculator->input->interestRatePerPeriod
    );

    $calculator->schedule->slice(0, -1)->each(function (ScheduledPayment $payment, int $index) use ($totalAmountPayable, $interest) {
        expect($payment)
            ->runningBalance->toEqual($totalAmountPayable->minus($interest->multipliedBy($index + 1)));
    });

    expect($calculator->schedule->last())
        ->runningBalance->toEqual(Money::make(0));
})->with('payment terms');

it('has consistent interest payments across all periods', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: $paymentTerm));
    $expectedInterest = $calculator->input->totalFinancedAmount->multipliedBy(
        $calculator->input->interestRatePerPeriod
    );

    $calculator->schedule->each(function (ScheduledPayment $payment) use ($expectedInterest) {
        expect($payment)->interest->toEqual($expectedInterest);
    });

    $calculator->schedule->slice(0, -1)->each(function (ScheduledPayment $payment) use ($expectedInterest) {
        expect($payment)->amount->toEqual($expectedInterest);
    });
})->with('payment terms');

it('calculates interest only across payment frequencies', function (
    PaymentTerm $paymentTerm,
    PaymentFrequency $frequency,
    int $periods,
) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(
        interestOnlyInput(periods: $periods, frequency: $frequency, paymentTerm: $paymentTerm)
    );

    expect($calculator->schedule)->toHaveCount($periods);

    $expectedInterest = $calculator->input->totalFinancedAmount->multipliedBy(
        $calculator->input->interestRatePerPeriod
    );

    $calculator->schedule->slice(0, -1)->each(function (ScheduledPayment $payment) use ($calculator, $expectedInterest) {
        expect($payment)
            ->principal->toEqual(Money::make(0))
            ->interest->toEqual($expectedInterest)
            ->amount->toEqual($expectedInterest)
            ->remainingPrincipal->toEqual($calculator->input->totalFinancedAmount);
    });

    expect($calculator->schedule->last())
        ->principal->toEqual($calculator->input->totalFinancedAmount)
        ->interest->toEqual($expectedInterest)
        ->amount->toEqual($calculator->input->totalFinancedAmount->add($expectedInterest))
        ->remainingPrincipal->toEqual(Money::make(0));
})->with('payment terms')->with([
    'Weekly' => [PaymentFrequency::Weekly, 52],
    'Fortnightly' => [PaymentFrequency::Fortnightly, 26],
    'Monthly' => [PaymentFrequency::Monthly, 12],
    'Quarterly' => [PaymentFrequency::Quarterly, 4],
]);

it('handles zero interest rate', function (PaymentTerm $paymentTerm) {
    test()->travelTo('2024-07-24');

    $calculator = new AmortisationCalculator(interestOnlyInput(annualInterestRate: 0.0, paymentTerm: $paymentTerm));

    expect($calculator)
        ->standardPayment->toEqual(Money::make(0))
        ->effectiveRate->toFloat()->toBe(0.0);

    $calculator->schedule->slice(0, -1)->each(function (ScheduledPayment $payment) use ($calculator) {
        expect($payment)
            ->principal->toEqual(Money::make(0))
            ->interest->toEqual(Money::make(0))
            ->amount->toEqual(Money::make(0))
            ->remainingPrincipal->toEqual($calculator->input->totalFinancedAmount);
    });

    expect($calculator->schedule->last())
        ->principal->toEqual($calculator->input->totalFinancedAmount)
        ->interest->toEqual(Money::make(0))
        ->remainingPrincipal->toEqual(Money::make(0))
        ->runningBalance->toEqual(Money::make(0));
})->with('payment terms');

it('does not route to the balanced amortisation calculator for interest only', function () {
    $calculator = AmortisationCalculator::fromInput(interestOnlyInput());

    expect($calculator)
        ->toBeInstanceOf(AmortisationCalculator::class)
        ->not->toBeInstanceOf(App\Calculators\StructuredPayments\BalancedAmortisationCalculator::class);
});

it('starts the schedule at the settlement date for in advance', function () {
    test()->travelTo('2024-07-24');

    $settlementDate = now()->toImmutable();
    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: PaymentTerm::inAdvance()));

    expect($calculator->schedule->first())
        ->date->toDateString()->toBe($settlementDate->toDateString());
});

it('starts the schedule one period after the settlement date for in arrears', function () {
    test()->travelTo('2024-07-24');

    $settlementDate = now()->toImmutable();
    $calculator = new AmortisationCalculator(interestOnlyInput(paymentTerm: PaymentTerm::inArrears()));

    expect($calculator->schedule->first())
        ->date->toDateString()->toBe($settlementDate->addMonthNoOverflow()->toDateString());
});

it('defaults to principal and interest when repayment type is not set', function () {
    $input = new Input(
        type: ProductType::InvestmentCommercialProperty,
        fundingAmount: Money::make(65_000),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        annualInterestRate: 8.54,
    );

    expect($input)
        ->repaymentType->toBe(RepaymentType::PrincipalAndInterest)
        ->isInterestOnly()->toBeFalse();
});
