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

    public static function fromArray(array $payment): self
    {
        return new self(
            method: FinancialMethod::tryFrom($payment['method'] ?? '') ?: FinancialMethod::Dollar,
            amount: $payment['amount'] ?? '0.00',
            percentage: $payment['percentage'] ?? '0.00',
        );
    }

    public static function fromFixedPayment(\App\Nodifi\Support\FixedPayment $fixedPayment): self
    {
        return new self(
            method: $fixedPayment->method,
            amount: $fixedPayment->amount->toDecimal(),
            percentage: (string) $fixedPayment->asPercent(),
        );
    }

    public static function zero(): self
    {
        return new self(
            method: FinancialMethod::Dollar,
            amount: '0.00',
            percentage: '0.00',
        );
    }
}
