<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Amortisation\Standard;

use App\Calculators\StructuredPayments\Amortise;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;

class InArrears extends Amortise
{
    /**
     * The total principal paid mustn't exceed the total financed amount. In order
     * To account for rounding errors we calculate the difference between each,
     * subtracting the delta from final principal and adding it to interest.
     *
     * @return array{\Brick\Math\BigDecimal, \Brick\Math\BigDecimal}
     */
    protected function balanceLastPayment(): array
    {
        $principal = $this->calculatePrincipal();
        $interest = $this->calculateInterest();

        $principalPaid = $this->schedule->reduce(
            fn (Money $carry, ScheduledPayment $payment) => $carry->plus($payment->principal),
            Money::make(0)
        );

        $delta = $this->totalFinancedAmount
            ->minus($this->balloon->amount)
            ->minus($principalPaid->toRational()->plus(Money::make($principal)));

        return [
            $principal->plus($delta->getAmount()),
            $interest->minus($delta->getAmount()),
        ];
    }

    protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        // Paying in arrears, we need to add interest to the first payment
        $this->remainingPrincipal = $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1),
            RoundingMode::DOWN
        )->minus($this->balancedPayment);

        [$principal, $interest] = [$this->calculatePrincipal(), $this->calculateInterest()];

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->remainingPrincipal->toMoney(),
            principal: Money::make($principal),
            interest: Money::make($interest),
            runningBalance: $this->runningBalance->toMoney(),
            amount: Money::make(
                $principal->plus($interest),
            ),
        );
    }

    protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment
    {
        [$principal, $interest] = $this->balanceLastPayment();

        $this->remainingPrincipal = $this->remainingPrincipal->minus($this->balancedPayment);
        $this->runningBalance = $this->runningBalance->minus($this->calculator->input->goalSeekValue);

        return new ScheduledPayment(
            period: $this->currentPeriod,
            date: $paymentDate,
            remainingPrincipal: $this->balancing ? $this->remainingPrincipal->toMoney() : $this->calculator->input->goalSeekValue,
            principal: Money::make($principal),
            // Sometimes the balanced payment will result in an interest payment < 0, which we don't want to show
            interest: Money::max(Money::make(0), Money::make($interest)),
            runningBalance: $this->runningBalance->toMoney(),
            amount: Money::make(
                $principal->plus($interest)->plus($this->calculator->input->goalSeekValue->getAmount())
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
            amount: Money::make(
                $principal->plus($interest),
            ),
        );
    }
}
