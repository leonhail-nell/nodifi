<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\Constants;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Collection;

class CalculateEffectiveRate
{
    public Money $interest;

    protected BigDecimal $effectiveRate;

    /**
     * This represents the scheduled payment currently being processed.
     */
    protected ScheduledPayment $payment;

    protected Money $actualPaymentDelta;

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     */
    public function __construct(
        public Collection $schedule,
        protected PaymentFrequency $paymentFrequency,
        protected PaymentTerm $paymentTerm,
        protected Money $principal,
        protected Money $balance,
        protected Money $balancedPayment,
        protected Money $actualPaymentAmount,
        float $annualEffectiveRate,
    ) {
        $this->interest = $this->balance->minus($this->principal);
        $this->effectiveRate = $this->calculateEffectiveRate($annualEffectiveRate);
        $this->actualPaymentDelta = $this->actualPaymentAmount->minus($this->balancedPayment);

        $this->goalSeek();
    }

    private function calculateInterest(): Money
    {
        if ($this->payment->period === 1 && $this->paymentTerm->isInAdvance()) {
            return Money::make(0);
        }

        return $this->principal->toRational()->multipliedBy($this->effectiveRate)->toMoney();
    }

    private function goalSeek(): void
    {
        $this->schedule = $this->schedule->map(function (ScheduledPayment $payment) {
            $this->payment = $payment;

            $interest = $this->calculateInterest();
            $principal = $payment->amount
                ->minus($this->actualPaymentAmount)
                ->plus($this->balancedPayment)
                ->minus($interest);

            $this->principal = $this->principal->minus($principal);
            $this->balance = $this->balance->minus($payment->amount);
            $this->interest = $this->interest->minus($interest)->plus($this->actualPaymentDelta);

            return new ScheduledPayment(
                period: $payment->period,
                date: $payment->date,
                remainingPrincipal: $this->principal,
                principal: $principal->plus($this->actualPaymentDelta),
                interest: $interest,
                runningBalance: $this->balance,
                amount: $payment->amount,
                additionalPayment: $payment->additionalPayment,
            );
        });
    }

    private function calculateEffectiveRate(float $effectiveRate): BigDecimal
    {
        $effectiveRate = BigDecimal::of($effectiveRate);

        $effectiveRatePerMonth = $effectiveRate->dividedBy(
            that: 12,
            scale: Constants::DEFAULT_SCALE,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        return match ($this->paymentFrequency) {
            PaymentFrequency::Fortnightly, PaymentFrequency::Weekly => $effectiveRate->dividedBy(
                that: $this->paymentFrequency->annualMultiplier(),
                scale: Constants::DEFAULT_SCALE,
                roundingMode: RoundingMode::HALF_EVEN,
            ),
            default => BigDecimal::of(pow(
                BigDecimal::one()->plus($effectiveRatePerMonth->toFloat())->toFloat(),
                BigDecimal::of(12)->dividedBy($this->paymentFrequency->annualMultiplier())->toFloat(),
            ))->minus(1)->toScale(scale: Constants::DEFAULT_SCALE, roundingMode: RoundingMode::HALF_EVEN)
        };
    }
}
