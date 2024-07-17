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

/**
 * Saves an asset with a single liability.
 */
class SaveAssetWithLiability
{
    public function __construct(
        private SaveAsset $saveAsset,
        private SaveLiability $saveLiability,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>  $people
     */
    public function __invoke(
        UpdateAssetData $assetData,
        UpdateLiabilityData $liabilityData,
        UpdateExpenseData $expenseData,
        Application $application,
        iterable $people = [],
        ?Asset $asset = null,
    ): Asset {
        $asset ??= Asset::create();
        $liability = $asset->liabilities->first() ?: Liability::create();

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
            ->attachParties($people);

        return $asset->refresh();
    }
}
