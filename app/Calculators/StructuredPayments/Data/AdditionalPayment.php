<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AdditionalPayment extends Data
{
    public function __construct(
        public int $period,
        public CarbonInterface $date,
        public Money $amount,
        public bool $plusRegularPayment = false,
    ) {}

    public static function none(int $period, CarbonInterface $date): static
    {
        return new self(
            period: $period,
            date: $date,
            amount: Money::make(0),
        );
    }
}
