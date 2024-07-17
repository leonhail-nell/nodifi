<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

/**
 * Saves an asset without liabilities.
 */
class SaveAsset
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>  $people
     */
    public function __invoke(
        UpdateAssetData $assetData,
        Application $application,
        iterable $people = [],
        ?Asset $asset = null,
    ): Asset {
        $asset ??= Asset::create();
        $asset->update($assetData->toArray());

        $asset->people()->detach();
        FinancialObject::from($asset->refresh())
            ->attachApplication($application)
            ->attachParties($people);

        return $asset->refresh();
    }
}
