<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OccupancyData extends Data
{
    public function __construct(
        public string $id,
        public ?OccupancySituation $occupancySituation,
        public ?ResidentialSituation $residentialSituation,
        public string $address,
        public ?DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
        public ?int $estimatedTermInMonths,
    ) {
    }

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new static(
            $occupancy->id,
            OccupancySituation::tryFrom($occupancy->occupancy_situation),
            ResidentialSituation::tryFrom($occupancy->residential_situation),
            $occupancy->address?->fullAddress() ?: '',
            $occupancy->start_date ?: null,
            $occupancy->end_date ?: null,
            $occupancy->total_months ?: null,
        );
    }
}
