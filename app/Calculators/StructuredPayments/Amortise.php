<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Amortisation\Balanced;
use App\Calculators\StructuredPayments\Amortisation\Standard;
use App\Calculators\StructuredPayments\Data\FixedPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\RationalMoney;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use MathPHP\Finance;

abstract class Amortise
{
    protected readonly RationalMoney $totalAmountPayable;

    protected FixedPayment $balloon;

    protected int $currentPeriod = 1;

    protected BigDecimal $interestRatePerPeriod;

    protected PaymentTerm $paymentTerm;

    protected int $periodCount;

    protected RationalMoney $previousPrincipal;

    protected RationalMoney $remainingPrincipal;

    protected RationalMoney $runningBalance;

    protected RationalMoney $balancedPayment;

    protected RationalMoney $standardPayment;

    protected RationalMoney $totalFinancedAmount;

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     */
    public function __construct(
        protected AmortisationCalculator $calculator,
        public Collection $schedule = new Collection(),
        protected bool $balancing = false,
    ) {
        $this->interestRatePerPeriod = $this->calculator->input->interestRatePerPeriod;
        $this->balancedPayment = $this->calculator->balancedPayment->toRational();
        $this->standardPayment = $this->calculator->standardPayment->toRational();
        $this->paymentTerm = $this->calculator->input->paymentTerm;
        $this->balloon = $this->calculator->input->balloon;
        $this->totalFinancedAmount = $this->calculator->input->totalFinancedAmount->toRational();
        $this->remainingPrincipal = $this->previousPrincipal = $this->totalFinancedAmount;
        $this->runningBalance = $this->totalAmountPayable = $this->calculator->totalAmountPayable->toRational();
    }

    public static function forCalculator(AmortisationCalculator $calculator): self
    {
        if ($calculator->hasAdditionalPayments()) {
            return match (true) {
                $calculator->input->paymentTerm->isInArrears() => new Balanced\InArrears(
                    calculator: $calculator,
                    schedule: (new Standard\InArrears($calculator, balancing: true))->calculate(),
                    additionalPayments: $calculator->additionalPayments,
                ),
                $calculator->input->paymentTerm->isInAdvance() => new Balanced\InAdvance(
                    calculator: $calculator,
                    schedule: (new Standard\InAdvance($calculator, balancing: true))->calculate(),
                    additionalPayments: $calculator->additionalPayments,
                ),
            };
        }

        return match (true) {
            $calculator->input->paymentTerm->isInArrears() => new Standard\InArrears($calculator),
            $calculator->input->paymentTerm->isInAdvance() => new Standard\InAdvance($calculator),
        };
    }

    abstract protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment;

    abstract protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment;

    abstract protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment;

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    public function calculate(): Collection
    {
        $date = null;

        foreach ($this->calculator->periods as $period => $date) {
            $this->calculateRunningBalance();

            $this->schedule->push(match (true) {
                $period === 0 => $this->firstPayment($date),
                $this->isLastArrearsPayment($period), $this->isLastAdvancePayment($period) => $this->lastPayment($date),
                default => $this->progressPayment($date)
            });

            $this->remainingPrincipal = $this->calculateRemainingPrincipal();

            $this->currentPeriod++;
        }

        return $this->schedule->when(
            $this->balloonPayment($date),
            fn (Collection $schedule, ScheduledPayment $payment) => $schedule->push($payment)
        );
    }

    protected function balloonPayment(?CarbonInterface $paymentDate): ?ScheduledPayment
    {
        return null;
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
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentTerm->isInAdvance(),
        ));

        // We need to calculate the delta between standard and balanced payments, in order
        // to handle situations where a user will explicitly pass an arbitrary value in.
        // We add this to the interest, such that we don't impact the paid principal.
        $delta = $this->standardPayment->minus($this->balancedPayment);
        $interest = $interest->minus($delta->getAmount());

        return $interest;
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
            present_value: $this->totalFinancedAmount->multipliedBy(-1, RoundingMode::DOWN)->toMoney()->toFloat(),
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentTerm->isInAdvance(),
        ));
    }

    protected function calculateRemainingPrincipal(): RationalMoney
    {
        return $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1),
            RoundingMode::DOWN
        );
    }

    protected function isLastArrearsPayment(int $period): bool
    {
        if (! $this->paymentTerm->isInArrears()) {
            return false;
        }

        return $period === ($this->calculator->periodCount - 1);
    }

    protected function isLastAdvancePayment(int $period): bool
    {
        if (! $this->paymentTerm->isInAdvance()) {
            return false;
        }

        if ($this->balloon->amount->isZero() && ! $this->calculator->input->hasAdditionalPayments()) {
            return $period === ($this->calculator->periodCount - 1);
        }

        return $this->currentPeriod === ($this->calculator->periodCount + 1);
    }

    private function calculateRunningBalance(): void
    {
        $this->runningBalance = $this->runningBalance->minus($this->balancedPayment);
    }
}
