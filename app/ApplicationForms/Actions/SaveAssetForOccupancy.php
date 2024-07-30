<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Models\Application\Asset;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;

class SaveAssetForOccupancy
{
    public function __invoke(Occupancy $occupancy, Person $person, UpdateAssetData $data): ?Asset
    {
        $asset = Asset::forPersonAndAddress(
            $person,
            $occupancy->address
        )->first();

        if (! $this->requiresAsset($occupancy)) {
            return $this->removeAssetFromOccupancy($asset);
        }

        $asset = (is_null($asset))
            ? $this->createAsset($occupancy, $person, $data)
            : $this->updateAsset($asset, $data);

        AssetOwnership::make($asset)->setOwnedOutright(
            ResidentialSituation::whenFilled($occupancy->residential_situation)?->isOwnOutright()
        );

        return $asset;
    }

    private function requiresAsset(Occupancy $occupancy): bool
    {
        return OccupancySituation::tryFrom($occupancy->occupancy_situation)?->isCurrent()
            && ResidentialSituation::tryFrom($occupancy->residential_situation)?->isPropertyOwner();
    }

    private function removeAssetFromOccupancy(?Asset $asset): ?Asset
    {
        $asset?->address()->dissociate()->save();

        return $asset;
    }

    private function createAsset(Occupancy $occupancy, Person $person, UpdateAssetData $data): Asset
    {
        return tap(Asset::create($data->toArray()), function ($asset) use ($occupancy, $person) {
            $person->assets()->save($asset);
            $person->application->assets()->save($asset);
            $occupancy->address->assets()->save($asset);
        });
    }

    private function updateAsset(Asset $asset, UpdateAssetData $data): Asset
    {
        return tap($asset)->update($data->toArray());
    }
}
