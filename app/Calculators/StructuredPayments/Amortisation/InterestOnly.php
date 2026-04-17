<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation;

use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use App\Nodifi\Money\RationalMoney;
use Carbon\CarbonInterface;

final class InterestOnly extends Amortise
{
    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $interest = $this->calculateInterestOnlyPayment();

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->calculator->input->totalFinancedAmount,
            principal: Money::make(0),
            interest: $interest,
            runningBalance: $this->runningBalance->toMoney(),
            amount: $interest,
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $interest = $this->calculateInterestOnlyPayment();

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->calculator->input->totalFinancedAmount,
            principal: Money::make(0),
            interest: $interest,
            runningBalance: $this->runningBalance->toMoney(),
            amount: $interest,
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $interest = $this->calculateInterestOnlyPayment();
        $principal = $this->totalFinancedAmount->toMoney();

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: Money::make(0),
            principal: $principal,
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $principal->add($interest),
        );
    }

    protected function calculateRemainingPrincipal(): RationalMoney
    {
        return $this->remainingPrincipal;
    }

    private function calculateInterestOnlyPayment(): Money
    {
        return $this->calculator->input->totalFinancedAmount->multipliedBy(
            $this->interestRatePerPeriod
        );
    }
}
