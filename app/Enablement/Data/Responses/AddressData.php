<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AddressData extends Data
{
    use FormatsIntervals;

    public function __construct(
        public ?string $fullAddress,
        public ?OccupancySituation $type,
        public ?ResidentialSituation $situation,
        public ?CarbonInterface $startDate,
        public ?CarbonInterface $endDate,
        public string $duration,
    ) {}

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new self(
            fullAddress: $occupancy->address?->fullAddress(),
            type: OccupancySituation::whenFilled($occupancy->occupancy_situation),
            situation: ResidentialSituation::whenFilled($occupancy->residential_situation),
            startDate: $occupancy->start_date,
            endDate: $occupancy->end_date,
            duration: self::toYearsMonths($occupancy->duration)
        );
    }
}
