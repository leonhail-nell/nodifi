<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use App\Nodifi\Money\RationalMoney;
use Carbon\CarbonInterface;

class AmortiseInAdvance extends Amortise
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

        $this->remainingPrincipal = $this->totalFinancedAmount->minus($this->standardPayment);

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
        $interest = $this->runningBalance->minus($this->remainingPrincipal);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: Money::make(0),
            principal: $this->remainingPrincipal->toMoney(),
            interest: $interest->toMoney(),
            runningBalance: Money::make(0),
            amount: $principal->plus($interest)->toMoney(),
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->standardPayment);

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
