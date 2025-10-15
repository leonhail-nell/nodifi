<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

final readonly class RecordTypeData
{
    public function __construct(
        public string $id,
        public string $name,
        public string $developerName,
        public string $sobjectType,
        public bool $isActive,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            name: $parameters['Name'] ?? '',
            developerName: $parameters['DeveloperName'] ?? '',
            sobjectType: $parameters['SobjectType'] ?? '',
            isActive: (bool) ($parameters['IsActive'] ?? false),
        );
    }
}
