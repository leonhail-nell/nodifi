<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation\Balanced;

use App\Calculators\StructuredPayments\AmortiseWithAdditionalPayments;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;

class InArrears extends AmortiseWithAdditionalPayments
{
    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$additional, $amount] = $this->calculatePaymentAmounts($paymentDate);

        $interest = $this->totalFinancedAmount->multipliedBy(
            $this->interestRatePerPeriod,
            RoundingMode::DOWN,
        );
        $principal = $amount->toRational()->minus($interest);

        $this->remainingPrincipal = $this->totalFinancedAmount->minus($principal);

        $this->runningBalance = $this->runningBalance->minus($amount);

        return new ScheduledPayment(
            period: 1,
            date: $paymentDate,
            additionalPayment: $additional,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $principal->toMoney(),
            interest: $interest->toMoney(),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $amount,
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$additional, $amount] = $this->calculatePaymentAmounts($paymentDate);

        $previousPrincipal = $this->remainingPrincipal;

        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1),
            RoundingMode::DOWN
        )->minus($amount);

        $principal = $previousPrincipal->minus($this->calculator->input->goalSeekValue);
        $interest = $amount->toRational()->minus($principal);
        $amount = $amount->plus($this->calculator->input->goalSeekValue);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            additionalPayment: $additional,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $principal->toMoney(),
            interest: $interest->toMoney(),
            runningBalance: Money::make(0),
            amount: $amount,
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$additional, $amount] = $this->calculatePaymentAmounts($paymentDate);

        $previousPrincipal = $this->remainingPrincipal;

        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1),
            RoundingMode::DOWN
        )->minus($amount);

        $principal = $previousPrincipal->minus($this->remainingPrincipal);
        $interest = $amount->toRational()->minus($principal);

        $this->runningBalance = $this->runningBalance->minus($amount);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            additionalPayment: $additional,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $principal->toMoney(),
            interest: $interest->toMoney(),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $amount,
        );
    }
}
