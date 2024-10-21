<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation\Balanced;

use App\Calculators\StructuredPayments\AmortiseWithAdditionalPayments;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;

class InAdvance extends AmortiseWithAdditionalPayments
{
    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$additional, $amount] = $this->calculatePaymentAmounts($paymentDate);

        $this->remainingPrincipal = $this->remainingPrincipal->minus($amount);
        $this->runningBalance = $this->runningBalance->minus($amount);

        return new ScheduledPayment(
            period: 1,
            date: $paymentDate,
            additionalPayment: $additional,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $amount,
            interest: Money::make(0),
            runningBalance: $this->runningBalance->toMoney(),
            amount: $amount,
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        $principal = $this->remainingPrincipal->minus($this->principalPaid())->toMoney();
        $interest = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod,
            RoundingMode::DOWN,
        )->toMoney();

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            additionalPayment: $this->additionalPaymentFor(),
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: $principal,
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $principal->plus($interest)->plus($this->actualPaymentDelta),
        );
    }

    protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$additional, $amount] = $this->calculatePaymentAmounts($paymentDate);

        $previousPrincipal = $this->remainingPrincipal;

        // Add interest to the remaining principal
        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1),
            RoundingMode::DOWN
        )->minus($amount);

        $principal = $previousPrincipal->minus($this->remainingPrincipal);
        $interest = $amount->toRational()->minus($principal)->plus($this->actualPaymentDelta);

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
