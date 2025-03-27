<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Data\Responses;

use App\Data\Data;
use App\Models\Application\ApplicationQuote;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationQuoteIndexData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $lender,
        public readonly string $productType,
        public readonly Money $loanAmount,
        public readonly Money $balloon,
        public readonly string $term,
        public readonly string $createdAt,
    ) {}

    public static function fromApplicationQuote(ApplicationQuote $applicationQuote): static
    {
        return new self(
            id: $applicationQuote->id,
            name: $applicationQuote->details->quoteName(),
            lender: $applicationQuote->details->lenderName(),
            productType: $applicationQuote->details->productType(),
            loanAmount: Money::make($applicationQuote->details->loanAmount()),
            balloon: Money::make($applicationQuote->details->balloonAmount()),
            term: $applicationQuote->details->loanTerm()
                ? vsprintf('%s %s', [
                    $applicationQuote->details->loanTerm(),
                    ($applicationQuote->details->loanFrequency() ?: Frequency::monthly())->suffix(),
                ])
                : '',
            createdAt: $applicationQuote->created_at?->format('d/m/Y') ?: '',
        );
    }
}
