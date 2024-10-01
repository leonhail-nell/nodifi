<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;

final readonly class Term
{
    public function __construct(
        public CarbonInterface $startDate,
        public CarbonInterface $endDate,
        public PaymentFrequency $frequency,
        public PaymentTerm $paymentTerm,
        public bool $isInclusive = false,
    ) {}

    public static function fromPeriods(
        CarbonInterface $startDate,
        int $periods,
        PaymentFrequency $frequency,
        PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
        bool $isInclusive = false,
    ): static {
        if ($paymentTerm->isInArrears()) {
            $startDate = $startDate->add($frequency->interval());
        }

        return new self(
            startDate: $startDate,
            endDate: $startDate->add($frequency->unit($periods)),
            frequency: $frequency,
            paymentTerm: $paymentTerm,
            isInclusive: $isInclusive,
        );
    }

    public function periods(): CarbonPeriod
    {
        return CarbonPeriod::start(date: $this->startDate, inclusive: true)
            ->end(date: $this->endDate, inclusive: $this->isInclusive)
            ->interval($this->frequency->interval());
    }
}
