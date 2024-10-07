<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Data\Responses;

use App\Data\Data;
use App\Models\Application\ApplicationQuote;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationQuoteData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?LenderComparisonData $lenderComparison,
        public readonly ?LoanCalculatorData $loanCalculator,
    ) {}

    public static function fromApplicationQuote(ApplicationQuote $applicationQuote): self
    {
        return new self(
            id: $applicationQuote->id,
            lenderComparison: $applicationQuote->isLenderComparison()
                ? LenderComparisonData::fromApplicationQuote($applicationQuote)
                : null,
            loanCalculator: $applicationQuote->isLoanCalculator()
                ? LoanCalculatorData::fromApplicationQuote($applicationQuote)
                : null,
        );
    }
}
