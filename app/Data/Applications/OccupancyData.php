<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class OccupancyData extends Data
{
    public function __construct(
        public int $id,
        public ?OccupancySituation $occupancySituation,
        public ResidentialSituation $residentialSituation,
        public ?AddressData $address,
        public ?DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
        public ?int $estimatedTermInMonths,
    ) {
    }

    public static function fromOccupancy(Occupancy $occupancy): OccupancyData
    {
        return new self(
            $occupancy->id,
            OccupancySituation::tryFrom($occupancy->occupancy_situation),
            ResidentialSituation::from($occupancy->residential_situation),
            $occupancy->address ? AddressData::from($occupancy->address) : null,
            $occupancy->start_date ?: null,
            $occupancy->end_date ?: null,
            $occupancy->estimated_term_in_months ?: null,
        );
    }
}
