<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class OrganisiationServicePlanData extends Data
{
    public function __construct(
        public int $organisationId,
        public string $planName,
        public string $internalCode,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            organisationId: $parameters['orgId'],
            planName: $parameters['servicePlanName'] ?? '',
            internalCode: $parameters['servicePlanInternalCode'] ?? '',
        );
    }
}
