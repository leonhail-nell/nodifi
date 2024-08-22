<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation\Standard;

use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use App\Nodifi\Money\RationalMoney;
use Carbon\CarbonInterface;

class InAdvance extends Amortise
{
    protected function calculateRemainingPrincipal(): RationalMoney
    {
        if ($this->currentPeriod === $this->calculator->periodCount) {
            return $this->remainingPrincipal;
        }

        return parent::calculateRemainingPrincipal();
    }

    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $this->remainingPrincipal = $this->totalFinancedAmount->minus($this->balancedPayment);

        return new ScheduledPayment(
            period: 1,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: Money::make($principal),
            interest: Money::make($interest),
            runningBalance: $this->runningBalance->toMoney(),
            amount: Money::make($principal->plus($interest)),
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->remainingPrincipal;
        $interest = $this->balloon->amount->toRational()->minus($this->remainingPrincipal);

        $principalPaid = $this->schedule->reduce(
            fn (Money $carry, ScheduledPayment $payment) => $carry->plus($payment->principal),
            Money::make(0)
        )->plus($principal->toMoney());
        $delta = $this->totalFinancedAmount->minus($principalPaid);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: Money::make(0),
            principal: $this->remainingPrincipal->plus($delta)->toMoney(),
            interest: $interest->minus($delta)->toMoney(),
            runningBalance: Money::make(0),
            amount: $principal->plus($interest)->toMoney(),
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->balancedPayment);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: Money::make($principal),
            interest: Money::make($interest),
            runningBalance: $this->runningBalance->toMoney(),
            amount: Money::make($principal->plus($interest)),
        );
    }
}
