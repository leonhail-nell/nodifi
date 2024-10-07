<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Data\Responses;

use App\Data\Data;
use App\Models\Application\ApplicationQuote;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LoanCalculatorData extends Data
{
    public function __construct(
        public readonly string $id,
    ) {}

    public static function fromApplicationQuote(ApplicationQuote $applicationQuote): self
    {
        return new self(
            id: $applicationQuote->loan_calculator_id ?? '',
        );
    }
}
