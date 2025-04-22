<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Models\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class ScheduledPaymentData
{
    public function __construct(
        public int $period,
        public CarbonInterface $date,
        public Money $paymentAmount,
        public bool $plusRegularPayment,
    ) {}

    public static function fromRequestArray(array $payment): self
    {
        return new self(
            period: (int) ($payment['period']),
            date: Date::parse($payment['date']),
            paymentAmount: new Money($payment['paymentAmount'] ?? '0'),
            plusRegularPayment: (bool) ($payment['plusRegularPayment'] ?? ''),
        );
    }

    public static function fromScheduledPayment(
        Application\ScheduledPayment $scheduledPayment,
    ): self {
        return new self(
            period: $scheduledPayment->period,
            date: $scheduledPayment->date,
            paymentAmount: new Money($scheduledPayment->payment_amount),
            plusRegularPayment: $scheduledPayment->plus_regular_payment,
        );
    }

    public function toModel(): Application\ScheduledPayment
    {
        return Application\ScheduledPayment::make([
            'period' => $this->period,
            'date' => $this->date,
            'payment_amount' => $this->paymentAmount,
            'plus_regular_payment' => $this->plusRegularPayment,
        ]);
    }

    public function toCalculatorInput(): ScheduledPayment
    {
        return new ScheduledPayment(
            period: $this->period,
            date: $this->date,
            paymentAmount: $this->paymentAmount->toDecimal(),
            plusRegularPayment: $this->plusRegularPayment,
        );
    }
}
