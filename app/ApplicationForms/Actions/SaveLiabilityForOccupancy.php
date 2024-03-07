<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;

class SaveLiabilityForOccupancy
{
    public function __invoke(
        Occupancy $occupancy,
        Person $person,
        ?Asset $asset,
        UpdateLiabilityData $data,
    ): ?Liability {
        $liability = is_null($asset) ? null : Liability::forPersonAndAsset(
            $person,
            $asset
        )->first();

        if (! $this->requiresLiability($occupancy)) {
            return $this->removeLiabilityFromAsset($liability, $asset);
        }

        return is_null($liability)
            ? $this->createLiability($person, $asset, $data)
            : $this->updateLiability($liability, $asset, $data);
    }

    private function requiresLiability(Occupancy $occupancy): bool
    {
        return OccupancySituation::tryFrom($occupancy->occupancy_situation)?->isCurrent()
            && ResidentialSituation::tryFrom($occupancy->residential_situation)?->isPropertyOwner();
    }

    private function removeLiabilityFromAsset(?Liability $liability, ?Asset $asset): ?Liability
    {
        $asset?->liabilities()->detach($liability);

        return $liability;
    }

    private function createLiability(Person $person, Asset $asset, UpdateLiabilityData $data): Liability
    {
        return tap(Liability::create($data->toArray()), function ($liability) use ($person, $asset) {
            $person->application->liabilities()->save($liability);
            $person->liabilities()->save($liability);
            $asset->liabilities()->save($liability);
        });
    }

    private function updateLiability(Liability $liability, Asset $asset, UpdateLiabilityData $data): Liability
    {
        return tap($liability, function ($liability) use ($data, $asset) {
            $liability->update($data->toArray());

            if ($asset && is_null($asset->liabilities->firstWhere('id', $liability->id))) {
                $liability->assets()->save($asset);
            }
        });
    }
}
