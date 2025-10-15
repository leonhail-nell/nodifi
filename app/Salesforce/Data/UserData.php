<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

final readonly class UserData
{
    public function __construct(
        public string $id,
        public string $email,
        public ?string $firstName,
        public ?string $lastName,
        public bool $isActive,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            email: $parameters['Email'] ?? '',
            firstName: $parameters['FirstName'] ?? null,
            lastName: $parameters['LastName'] ?? null,
            isActive: (bool) ($parameters['IsActive'] ?? false),
        );
    }
}
