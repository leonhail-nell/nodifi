<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Data;

final class BedrockRetrieveResultMetadata extends Data
{
    public function __construct(
        public ?string $lender,
        public ?string $facetName,
        public ?float $sourceId,
        public ?string $facetType,
        public ?string $loanType,
        public ?string $applicantType,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            lender: $data['lender'] ?? null,
            facetName: $data['facet_name'] ?? null,
            sourceId: $data['source_id'] ?? null,
            facetType: $data['facet_type'] ?? null,
            loanType: $data['loan_type'] ?? null,
            applicantType: $data['applicant_type'] ?? null,
        );
    }
}
