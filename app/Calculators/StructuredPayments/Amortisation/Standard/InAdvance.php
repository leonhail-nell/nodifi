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
        if ($this->balloon->amount->isPositive()) {
            return $this->balloonPayment($paymentDate);
        }

        $principalPaid = $this->schedule->reduce(
            fn (Money $carry, ScheduledPayment $payment) => $carry->plus($payment->principal),
            Money::make(0)
        );

        $principal = $this->totalFinancedAmount->minus($principalPaid);
        $interest = $this->balancedPayment->minus($principal);

        $this->remainingPrincipal = $this->remainingPrincipal
            ->minus($this->balloon->amount)
            ->minus($this->balancedPayment);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->balancing ? $this->remainingPrincipal->toMoney() : Money::make(0),
            principal: $principal->toMoney(),
            interest: $interest->toMoney(),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $interest->plus($principal)->toMoney(),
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

    protected function balloonPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->balancedPayment);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->balancing ? $this->remainingPrincipal->toMoney() : Money::make(0),
            principal: $this->calculator->input->goalSeekValue,
            interest: $this->balloon->amount->toRational()->minus($this->calculator->input->goalSeekValue)->toMoney(),
            runningBalance: Money::make(0),
            amount: $this->balloon->amount,
        );
    }
}
