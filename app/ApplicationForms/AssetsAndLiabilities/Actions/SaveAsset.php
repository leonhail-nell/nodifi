<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Collection;

/**
 * Saves an asset without liabilities.
 */
class SaveAsset
{
    /**
     * @param  Collection<array-key, Person>|Collection<array-key, Business>  $parties
     */
    public function __invoke(
        UpdateAssetData $assetData,
        Application $application,
        Collection $parties = new Collection(),
        ?Asset $asset = null,
    ): Asset {
        $asset ??= Asset::create();
        $asset->update($assetData->toArray());

        $asset->people()->detach();
        $asset->businesses()->detach();

        FinancialObject::from($asset->refresh())
            ->attachApplication($application)
            ->attachParties($parties);

        return $asset->refresh();
    }
}
