<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\Data\CalculatorOutput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class Output extends CalculatorOutput
{
    public readonly bool $shouldDisplayRemainingPrincipal;

    public readonly Money $totalRepayments;

    public readonly Money $totalInterestPayable;

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     */
    public function __construct(
        public readonly float $effectiveRate,
        public readonly float $effectiveInterestRate,
        public readonly Money $amountFinancedExBrokerage,
        public readonly Money $amountFinancedIncBrokerage,
        public readonly Money $totalAmountFinanced,
        public readonly Money $regularPayment,
        public readonly Money $totalAmountFinancedExBrokerage,
        public readonly Money $totalAmountFinancedIncBrokerage,
        /** @var \Illuminate\Support\Collection<\App\Calculators\StructuredPayments\Data\ScheduledPayment> */
        public readonly Collection $schedule,
        public readonly Money $repaymentExGst = new Money(0),
        public readonly Money $repaymentGstAmount = new Money(0),
        public readonly Money $repaymentTotalIncGst = new Money(0),
        public readonly Money $totalBalancePayable = new Money(0),
        public readonly Money $claimableGst = new Money(0),
        public readonly Money $luxuryCarTax = new Money(0),
        public readonly Money $nonClaimableGst = new Money(0),
        public readonly Money $gstAmount = new Money(0),
        public readonly Money $financedFees = new Money(0),
        public readonly Money $upfrontFees = new Money(0),
    ) {
        $this->totalRepayments = $this->schedule->reduce(
            callback: fn (Money $carry, ScheduledPayment $payment) => $carry->plus($payment->amount),
            initial: Money::make(0)
        );

        $this->totalInterestPayable = $this->totalRepayments->minus($this->amountFinancedExBrokerage);
        $this->shouldDisplayRemainingPrincipal = $this->schedule->sum(fn (ScheduledPayment $payment) => $payment->remainingPrincipal->toFloat()) > 0;
    }

    public static function fromLoanAndCalculator(Calculator $calculator): ?self
    {
        $loan = $calculator->application?->loan;

        Log::info('Building structured payments calculator output from calculator and loan.', [
            'calculator' => $calculator->id,
            'loan' => $loan?->id,
        ]);

        if ($calculator->type !== CalculatorType::AmortisationCalculator || is_null($loan)) {
            return null;
        }

        /** @var \App\Calculators\StructuredPayments\Data\AmortisationFormData $form */
        $form = $calculator->input;

        return app(CalculateStructuredPayments::class)->__invoke(
            $form->toInput()->withLoanDetails($loan),
            $calculator->amortisationSchedule,
        );
    }

    public static function fromCalculator(Calculator $calculator): ?self
    {
        Log::info('Building structured payments calculator output from calculator.', [
            'calculator' => $calculator->id,
        ]);

        if ($calculator->type !== CalculatorType::AmortisationCalculator) {
            return null;
        }

        /** @var \App\Calculators\StructuredPayments\Data\AmortisationFormData $form */
        $form = $calculator->input;

        return app(CalculateStructuredPayments::class)->__invoke(
            $form->toInput(),
            $calculator->amortisationSchedule
        );
    }
}
