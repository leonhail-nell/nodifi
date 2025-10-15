<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

final readonly class NoteData
{
    public function __construct(
        public string $id,
        public ?string $title,
        public ?string $body,
        public ?string $parentId,
        public ?int $ownerId,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            title: $parameters['Title'] ?? null,
            body: $parameters['Body'] ?? null,
            parentId: $parameters['ParentId'] ?? null,
            ownerId: ($ownerId = $parameters['Owner']['NodifiUserId__c'] ?? null) ? (int) $ownerId : null,
        );
    }
}
