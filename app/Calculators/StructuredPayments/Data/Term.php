<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;

final readonly class Term
{
    public function __construct(
        public CarbonInterface $startDate,
        public CarbonInterface $endDate,
        public Frequency $frequency,
        public PaymentTerm $paymentTerm,
    ) {}

    public static function fromPeriods(
        CarbonInterface $startDate,
        int $periods,
        Frequency $frequency,
        PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
    ): static {
        if ($paymentTerm->isInArrears()) {
            $startDate = $startDate->add($frequency->interval());
        }

        return new self(
            startDate: $startDate,
            endDate: $startDate->add($frequency->unit($periods)),
            frequency: $frequency,
            paymentTerm: $paymentTerm,
        );
    }

    public function periods(): CarbonPeriod
    {
        return CarbonPeriod::start(date: $this->startDate, inclusive: true)
            ->end(date: $this->endDate, inclusive: $this->paymentTerm->isInAdvance())
            ->interval($this->frequency->interval());
    }
}
