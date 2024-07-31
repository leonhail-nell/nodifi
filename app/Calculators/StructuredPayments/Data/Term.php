<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\StructuredPayments\Enums\PaymentMode;
use App\Nodifi\Enum\Values\Frequency;
use Carbon\CarbonInterface;

final readonly class Term
{
    public function __construct(
        public CarbonInterface $startDate,
        public CarbonInterface $endDate,
    ) {}

    public static function fromPeriods(
        CarbonInterface $startDate,
        int $periods,
        Frequency $frequency,
        PaymentMode $paymentMode = PaymentMode::Arrears,
    ): static {
        if ($paymentMode === PaymentMode::Arrears) {
            $startDate = $startDate->add($frequency->interval());
        }

        return new self(
            startDate: $startDate,
            endDate: $startDate->add($frequency->unit($periods)),
        );
    }
}
