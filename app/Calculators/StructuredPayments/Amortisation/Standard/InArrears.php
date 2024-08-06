<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation\Standard;

use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

class InArrears extends Amortise
{
    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        // Paying in arrears, we need to add interest to the first payment
        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1)
        )->minus($this->balancedPayment);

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

        $this->remainingPrincipal = $this->balloon->amount->toRational();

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
