<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enums\FinancialMethod;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FixedPayment extends Data
{
    public function __construct(
        public readonly FinancialMethod $method,
        public readonly Money $amount,
        public readonly float $percentage,
    ) {}

    public static function fromFixedPayment(\App\Nodifi\Support\FixedPayment $fixedPayment): self
    {
        return new self(
            method: $fixedPayment->method,
            amount: $fixedPayment->amount,
            percentage: $fixedPayment->asPercent()->toFloat(),
        );
    }
}
