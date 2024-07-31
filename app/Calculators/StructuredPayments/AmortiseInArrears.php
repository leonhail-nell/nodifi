<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

class AmortiseInArrears extends Amortise
{
    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        // Paying in arrears, we need to add interest to the first payment
        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1)
        )->minus($this->standardPayment);

        [$principal, $interest] = [$this->calculatePrincipal(), $this->calculateInterest()];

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

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->standardPayment);

        $this->runningBalance = $this->runningBalance->minus($this->balloon->amount->getAmount());

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: Money::make($principal),
            interest: Money::make($interest),
            runningBalance: $this->runningBalance->toMoney(),
            amount: Money::make($principal
                ->plus($interest)
                ->plus($this->balloon->amount->getAmount())
            ),
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$principal, $interest] = [$this->calculatePrincipal(), $this->calculateInterest()];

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
