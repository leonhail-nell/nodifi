<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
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
        $asset = $occupancy->person && $occupancy->address
            ? Asset::forPersonAndAddress(
                $occupancy->person,
                $occupancy->address
            )->first()
            : null;

        $expense = $occupancy->person && $occupancy->address
            ? Expense::forPersonAndAddress(
                $occupancy->person,
                $occupancy->address
            )->first()
            : null;

        $liability = $asset && $occupancy->person
            ? Liability::forPersonAndAsset(
                $occupancy->person,
                $asset
            )->first()
            : null;

        return new static(
            id: $occupancy?->id,
            applicationGuid: $occupancy?->application?->guid,
            address: AddressData::tryFrom($occupancy?->address),
            assetDetails: AssetData::tryFrom($asset),
            expenseDetails: ExpenseData::tryFrom($expense),
            liabilityDetails: LiabilityData::tryFrom($liability),
            type: OccupancySituation::whenFilled($occupancy->occupancy_situation),
            situation: ResidentialSituation::whenFilled($occupancy->residential_situation),
            startDate: $occupancy->start_date,
            endDate: $occupancy->end_date
        );
    }
}
