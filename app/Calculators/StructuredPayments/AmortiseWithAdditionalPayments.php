<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use Brick\Math\BigDecimal;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use MathPHP\Finance;

abstract class AmortiseWithAdditionalPayments extends Amortise
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\AdditionalPayment>  $additionalPayments
     */
    public function __construct(
        protected AmortisationCalculator $calculator,
        public Collection $schedule,
        public Collection $additionalPayments,
    ) {
        parent::__construct($calculator, $schedule);

        $this->remainingPrincipal = $this->previousPrincipal = $this->totalFinancedAmount;
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    public function calculate(): Collection
    {
        return $this->schedule->map(function (ScheduledPayment $payment, int $period) {
            $this->currentPeriod = $payment->period;

            return match (true) {
                $payment->period === 1 => $this->firstPayment($payment->date),
                $this->isLastArrearsPayment($period), $this->isLastAdvancePayment($period) => $this->lastPayment($payment->date),
                default => $this->progressPayment($payment->date),
            };
        });
    }

    protected function calculateInterest(): BigDecimal
    {
        if ($this->currentPeriod > $this->calculator->periodCount) {
            return BigDecimal::zero();
        }

        $interest = BigDecimal::of(Finance::ipmt(
            rate: $this->interestRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->totalFinancedAmount->toMoney()->negated()->toFloat(),
            future_value: 0,
            beginning: $this->paymentTerm->isInAdvance(),
        ));

        // We need to calculate the delta between standard and balanced payments, in order
        // to handle situations where a user will explicitly pass an arbitrary value in.
        // We add this to the interest, such that we don't impact the paid principal.
        return $interest->minus($this->actualPaymentDelta->getAmount());
    }

    /**
     * @return array{\App\Calculators\StructuredPayments\Data\AdditionalPayment, \App\Nodifi\Money\Money}
     */
    protected function calculatePaymentAmounts(CarbonInterface $date): array
    {
        $additional = $this->additionalPaymentFor();

        $amount = match (true) {
            $additional?->plusRegularPayment === true => $this->actualPaymentAmount->plus($additional->amount)->toRational(),
            $additional?->plusRegularPayment === false => $additional->amount->toRational(),
            default => $this->actualPaymentAmount->toRational(),
        };

        return [
            $additional ?: AdditionalPayment::none($this->currentPeriod, $date),
            $amount->toMoney(),
        ];
    }

    protected function calculatePrincipal(): BigDecimal
    {
        if ($this->currentPeriod > $this->calculator->periodCount) {
            return BigDecimal::of($this->balloon->amount->getAmount());
        }

        return BigDecimal::of(Finance::ppmt(
            rate: $this->interestRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->totalFinancedAmount->toMoney()->negated()->toFloat(),
            future_value: 0,
            beginning: $this->paymentTerm->isInAdvance(),
        ));
    }

    protected function additionalPaymentFor(): ?AdditionalPayment
    {
        return $this->additionalPayments->firstWhere('period', $this->currentPeriod);
    }

    protected function isLastAdvancePayment(int $period): bool
    {
        if (! $this->paymentTerm->isInAdvance()) {
            return false;
        }

        if ($this->balloon->amount->isPositive()) {
            return $period === $this->calculator->periodCount;
        }

        return $period === ($this->calculator->periodCount + 1);
    }
}
