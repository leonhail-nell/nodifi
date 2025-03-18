<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class ServicePlanData extends Data
{
    /**
     * @param  \App\MyCRM\Data\Brokers\OrganisiationServicePlanData[]  $organisations
     */
    public function __construct(
        public array $organisations,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            organisations: array_map(OrganisiationServicePlanData::fromArray(...), $parameters['orgs'] ?? []),
        );
    }
}
