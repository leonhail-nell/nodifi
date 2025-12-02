<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Data;

final class BedrockRetrieveResultMetadata extends Data
{
    public function __construct(
        public ?string $lender,
        public ?string $facetName,
        public ?string $sourceId,
        public ?string $facetType,
        public ?string $loanType,
        public ?string $applicantType,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            lender: $data['lender'] ?? null,
            facetName: $data['facetName'] ?? null,
            sourceId: $data['sourceId'] ?? null,
            facetType: $data['facetType'] ?? null,
            loanType: $data['loanType'] ?? null,
            applicantType: $data['applicantType'] ?? null,
        );
    }

    public static function fromBedrockResult(array $data): self
    {
        return new self(
            lender: $data['lender'] ?? null,
            facetName: $data['source'] ?? null,
            sourceId: $data['x-amz-bedrock-kb-chunk-id'] ?? null,
            facetType: $data['type'] ?? null,
            loanType: $data['loan_type'] ?? null,
            applicantType: $data['applicant_type'] ?? null,
        );
    }
}
