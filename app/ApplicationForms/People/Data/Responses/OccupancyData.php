<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use DateTimeImmutable;

class OccupancyData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $applicationGuid,
        public ?AddressData $address,
        public ?AssetData $assetDetails,
        public ?ExpenseData $expenseDetails,
        public ?LiabilityData $liabilityDetails,
        public ?OccupancySituation $type,
        public ?ResidentialSituation $situation,
        public ?DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
    ) {
    }

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new static(
            id: $occupancy?->id,
            applicationGuid: $occupancy?->application?->guid,
            address: AddressData::tryFrom($occupancy?->address),
            assetDetails: AssetData::tryFrom($occupancy?->address?->assets?->first()),
            expenseDetails: ExpenseData::tryFrom($occupancy?->address?->assets?->first()?->expenses?->first()),
            liabilityDetails: LiabilityData::tryFrom($occupancy?->address?->assets?->first()?->liabilities?->first()),
            type: OccupancySituation::whenFilled($occupancy->occupancy_situation),
            situation: ResidentialSituation::whenFilled($occupancy->residential_situation),
            startDate: $occupancy->start_date,
            endDate: $occupancy->end_date
        );
    }
}
