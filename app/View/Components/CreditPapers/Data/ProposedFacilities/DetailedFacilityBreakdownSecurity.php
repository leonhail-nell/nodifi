<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers\Data\ProposedFacilities;

use App\Models\Application\CommercialScenarioSecurity;

final readonly class DetailedFacilityBreakdownSecurity
{
    private function __construct(
        public string $key,
        public string $description,
        public string $owner,
        public string $comments,
    ) {}

    public static function fromSecurity(CommercialScenarioSecurity $security): self
    {
        return new self(
            key: $security->key,
            description: $security->description,
            owner: $security->owner_names ?: '-',
            comments: $security->comments,
        );
    }
}
