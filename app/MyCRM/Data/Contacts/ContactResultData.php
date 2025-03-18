<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts;

use App\MyCRM\Data;
use App\MyCRM\Enums\ContactType;

final class ContactResultData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public ?ContactType $type,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['personId'] ?? $parameters['entityId'],
            name: (string) ($parameters['fullName'] ?? $parameters['name'] ?? ''),
            type: ContactType::fromContact($parameters),
        );
    }
}
