<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts;

use App\MyCRM\Contracts\CreatedResource;
use App\MyCRM\Data;
use App\MyCRM\Enums\ContactType;

final class ContactCreatedData extends Data implements CreatedResource
{
    public function __construct(
        public int $id,
        public ContactType $type,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: (int) ($parameters['personId'] ?? $parameters['entityId'] ?? 0),
            type: ContactType::fromContact($parameters),
        );
    }

    public function id(): int
    {
        return $this->id;
    }

    public function type(): string
    {
        return (string) $this->type->value;
    }
}
