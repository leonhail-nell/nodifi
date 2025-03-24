<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\MyCRM\Data;
use App\MyCRM\Data\Engagements\Contacts\ContactGroupData;

final class EngagementWithPersonCreatedData extends Data
{
    public function __construct(
        public int $engagementId,
        public ContactGroupData $contact,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            engagementId: (int) $parameters['engagementId'],
            contact: ContactGroupData::fromArray($parameters['contactGroup'] ?? []),
        );
    }
}
