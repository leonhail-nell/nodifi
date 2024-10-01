<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Data\Responses;

use App\Data\Data;
use App\Models\Application\ApplicationQuote;
use App\Nodifi\Money\Money;

final class ApplicationQuoteIndexData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $productType,
        public readonly ?Money $loanAmount,
        public readonly ?Money $balloon,
        public readonly string $term,
        public readonly string $createdAt,
    ) {}

    public static function fromApplicationQuote(ApplicationQuote $applicationQuote): static
    {
        return new self(
            id: $applicationQuote->id,
            name: $applicationQuote->details->quoteName(),
            productType: $applicationQuote->details->productType(),
            loanAmount: Money::makeWhen($applicationQuote->details->loanAmount()),
            balloon: Money::makeWhen($applicationQuote->details->balloonAmount()),
            term: $applicationQuote->details->loanTerm()
                ? sprintf('%s Months', $applicationQuote->details->loanTerm())
                : '',
            createdAt: $applicationQuote->created_at?->format('d/m/Y') ?: '',
        );
    }
}
