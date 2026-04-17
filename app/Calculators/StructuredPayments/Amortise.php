<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Amortisation\Balanced;
use App\Calculators\StructuredPayments\Amortisation\InterestOnly;
use App\Calculators\StructuredPayments\Amortisation\Standard;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use App\Nodifi\Money\RationalMoney;
use App\Nodifi\Support\FixedPayment;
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

    protected BigDecimal $effectiveRatePerPeriod;

    protected PaymentTerm $paymentTerm;

    protected int $periodCount;

    protected RationalMoney $previousPrincipal;

    protected RationalMoney $remainingPrincipal;

    protected RationalMoney $runningBalance;

    protected RationalMoney $balancedPayment;

    protected RationalMoney $standardPayment;

    protected RationalMoney $totalFinancedAmount;

    protected Money $actualPaymentAmount;

    protected RationalMoney $actualPaymentDelta;

    /**
     * @param  Collection<int, ScheduledPayment>  $schedule
     */
    public function __construct(
        protected AmortisationCalculator $calculator,
        public Collection $schedule = new Collection(),
        protected bool $balancing = false,
    ) {
        $this->interestRatePerPeriod = $this->calculator->input->interestRatePerPeriod;
        $this->effectiveRatePerPeriod = $this->calculator->effectiveRatePerPeriod;
        $this->balancedPayment = $this->calculator->balancedPayment->toRational();
        $this->standardPayment = $this->calculator->standardPayment->toRational();
        $this->actualPaymentAmount = $this->calculator->actualPaymentAmount;
        $this->actualPaymentDelta = $this->actualPaymentAmount->minus($this->balancedPayment)->toRational();
        $this->paymentTerm = $this->calculator->input->paymentTerm;
        $this->balloon = $this->calculator->input->balloon;
        $this->totalFinancedAmount = $this->calculator->input->totalFinancedAmount->toRational();
        $this->remainingPrincipal = $this->previousPrincipal = $this->calculator->input->financedAmountExBrokerage->toRational();
        $this->runningBalance = $this->totalAmountPayable = $this->calculator->totalAmountPayable->toRational();
    }

    public static function forCalculator(AmortisationCalculator $calculator): self
    {
        if ($calculator->input->isInterestOnly()) {
            return new InterestOnly($calculator);
        }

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
     * @return Collection<int, ScheduledPayment>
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

        return $this->schedule;
    }

    protected function calculateInterest(): BigDecimal
    {
        if ($this->currentPeriod > $this->calculator->periodCount) {
            return BigDecimal::zero();
        }

        $interest = BigDecimal::of(Finance::ipmt(
            rate: $this->calculator->effectiveRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->calculator->input->financedAmountExBrokerage->negated()->toFloat(),
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentTerm->isInAdvance(),
        ));

        // We need to calculate the delta between standard and balanced payments, in order
        // to handle situations where a user will explicitly pass an arbitrary value in.
        // We add this to the interest, such that we don't impact the paid principal.
        return $interest->plus($this->actualPaymentDelta->getAmount());
    }

    protected function calculatePrincipal(): BigDecimal
    {
        if ($this->currentPeriod > $this->calculator->periodCount) {
            return BigDecimal::of($this->balloon->amount->getAmount());
        }

        return BigDecimal::of(Finance::ppmt(
            rate: $this->calculator->effectiveRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->calculator->input->financedAmountExBrokerage->negated()->toFloat(),
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentTerm->isInAdvance(),
        ));
    }

    protected function calculateRemainingPrincipal(): RationalMoney
    {
        return $this->remainingPrincipal->multipliedBy(
            $this->effectiveRatePerPeriod->plus(1),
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

        if ($this->balloon->amount->isPositive()) {
            return $period === $this->calculator->periodCount;
        }

        return $this->currentPeriod === $this->calculator->periodCount;
    }

    protected function principalPaid(): Money
    {
        return $this->schedule->reduce(
            fn (Money $carry, ScheduledPayment $payment) => Money::make($carry->plus($payment->principal->getAmount())),
            Money::make(0),
        );
    }

    protected function calculateRunningBalance(): void
    {
        $this->runningBalance = $this->runningBalance->minus($this->balancedPayment);
    }
}
