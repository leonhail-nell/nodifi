<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements\Contacts;

use App\MyCRM\Data;

final class ContactGroupData extends Data
{
    /**
     * @param  \App\MyCRM\Data\Engagements\Contacts\CreatedClientData[]  $people
     */
    public function __construct(
        public int $familyId,
        public array $people,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            familyId: (int) $parameters['familyId'],
            people: array_map(CreatedClientData::fromArray(...), $parameters['persons'] ?? []),
        );
    }
}
