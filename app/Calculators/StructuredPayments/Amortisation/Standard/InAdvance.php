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
        $this->remainingPrincipal = $this->calculator->input->financedAmountExBrokerage->toRational()
            ->minus($this->actualPaymentAmount);

        return new ScheduledPayment(
            period: 1,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $this->actualPaymentAmount,
            interest: Money::make(0),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $this->actualPaymentAmount,
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        if ($this->balloon->amount->isPositive()) {
            return $this->balloonPayment($paymentDate);
        }

        $principal = $this->totalFinancedAmount
            ->minus($this->principalPaid())
            ->minus($this->totalFinancedAmount->minus($this->calculator->input->financedAmountExBrokerage));
        $interest = $this->actualPaymentAmount->minus($principal);

        $this->remainingPrincipal = $this->remainingPrincipal
            ->minus($this->balloon->amount)
            ->minus($this->actualPaymentAmount);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->balancing ? $this->remainingPrincipal->toMoney() : Money::make(0),
            principal: $principal->toMoney(),
            interest: $interest,
            runningBalance: $this->runningBalance->toMoney(),
            amount: $this->actualPaymentAmount,
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->actualPaymentAmount);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: Money::make($principal),
            interest: Money::make($interest),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $this->actualPaymentAmount,
        );
    }

    protected function balloonPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->balancedPayment);

        $principal = $this->totalFinancedAmount->minus($this->principalPaid())->minus(
            $this->totalFinancedAmount->minus($this->calculator->input->financedAmountExBrokerage)
        );
        $interest = $this->balloon->amount->minus($principal);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->balancing ? $this->remainingPrincipal->toMoney() : Money::make(0),
            principal: $principal->toMoney(),
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $this->balloon->amount,
        );
    }
}
