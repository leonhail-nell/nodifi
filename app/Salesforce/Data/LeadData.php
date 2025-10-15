<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

final readonly class LeadData
{
    public function __construct(
        public string $id,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $phone,
        public ?string $company,
        public ?string $status,
        public ?string $source,
        public ?string $recordTypeId,
        public ?int $ownerId,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            firstName: $parameters['FirstName'] ?? null,
            lastName: $parameters['LastName'] ?? null,
            email: $parameters['Email'] ?? null,
            phone: $parameters['Phone'] ?? null,
            company: $parameters['Company'] ?? null,
            status: $parameters['Status'] ?? null,
            source: $parameters['LeadSource'] ?? null,
            recordTypeId: $parameters['RecordTypeId'] ?? null,
            ownerId: ($ownerId = $parameters['Owner']['NodifiUserId__c'] ?? null) ? (int) $ownerId : null,
        );
    }
}
