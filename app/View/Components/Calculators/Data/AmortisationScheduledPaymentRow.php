<?php

declare(strict_types=1);

namespace App\View\Components\Calculators\Data;

use App\Calculators\StructuredPayments\Data\ScheduledPayment;

final readonly class AmortisationScheduledPaymentRow
{
    public function __construct(
        public int $period,
        public string $date,
        public string $amount,
        public string $interest,
        public string $principal,
        public string $runningBalance,
        public string $remainingPrincipal,
    ) {}

    public static function fromScheduledPayment(ScheduledPayment $scheduledPayment): self
    {
        return new self(
            $scheduledPayment->period,
            $scheduledPayment->date->format('d/m/Y'),
            $scheduledPayment->amount->toDollars(),
            $scheduledPayment->interest->toDollars(),
            $scheduledPayment->principal->toDollars(),
            $scheduledPayment->runningBalance->toDollars(),
            $scheduledPayment->remainingPrincipal->toDollars(),
        );
    }
}
