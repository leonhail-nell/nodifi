<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data\Input;

use App\Data\Data;
use App\Enums\FinancialMethod;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FixedPayment extends Data
{
    public function __construct(
        public FinancialMethod $method,
        public string $amount,
        public string $percentage,
    ) {}

    public static function fromArray(array $payment): static
    {
        return new static(
            method: FinancialMethod::tryFrom($payment['method'] ?? '') ?: FinancialMethod::Dollar,
            amount: $payment['amount'] ?? '0.00',
            percentage: $payment['percentage'] ?? '0.00',
        );
    }
}
