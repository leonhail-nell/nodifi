<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final readonly class OpportunityData
{
    public function __construct(
        public string $id,
        public ?string $name,
        public ?string $stageName,
        public ?float $amount,
        public ?CarbonInterface $closeDate,
        public ?int $ownerId,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            name: $parameters['Name'] ?? null,
            stageName: $parameters['StageName'] ?? null,
            amount: ($amount = $parameters['Amount'] ?? null) ? (float) $amount : null,
            closeDate: ($date = $parameters['CloseDate'] ?? '') ? Date::parse($date) : null,
            ownerId: ($ownerId = $parameters['Owner']['NodifiUserId__c'] ?? null) ? (int) $ownerId : null,
        );
    }
}
