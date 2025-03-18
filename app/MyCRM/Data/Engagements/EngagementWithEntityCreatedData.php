<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\MyCRM\Data;

final class EngagementWithEntityCreatedData extends Data
{
    public function __construct(
        public int $engagementId,
        public int $familyId,
        public int $familyAssociatedEntityId,
    ) {}

    /**
     * @param  array{'engagementId': int, 'familyId': int, 'familyAssociatedEntityId': int}  $parameters
     */
    public static function fromArray(array $parameters): static
    {
        return new self(
            engagementId: (int) $parameters['engagementId'],
            familyId: (int) $parameters['familyId'],
            familyAssociatedEntityId: (int) $parameters['familyAssociatedEntityId'],
        );
    }
}
