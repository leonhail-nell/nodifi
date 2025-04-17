<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Collection;

/**
 * Saves an asset with a single liability.
 */
class SaveAssetWithLiability
{
    public function __construct(
        private SaveAsset $saveAsset,
        private SaveLiability $saveLiability,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>|\Illuminate\Support\Collection<array-key, \App\Models\Application\Business>  $parties
     */
    public function __invoke(
        UpdateAssetData $assetData,
        UpdateLiabilityData $liabilityData,
        UpdateExpenseData $expenseData,
        Application $application,
        Collection $parties = new Collection(),
        ?Asset $asset = null,
        ?Liability $liability = null,
    ): Asset {
        $asset ??= Asset::create();
        $liability = $liability ?: $asset->liabilities->first() ?: Liability::create();

        $this->saveLiability->__invoke(
            application: $application,
            liability: $liability,
            liabilityData: $liabilityData,
            expenseData: $expenseData,
        );

        $this->saveAsset->__invoke(
            application: $application,
            asset: $asset,
            assetData: $assetData,
        );

        FinancialObject::from($asset)
            ->addLiability(
                liability: $liability,
                attachedExpense: $liability->expenses->first()
            )
            ->attachParties($parties);

        return $asset->refresh();
    }
}
