<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Collection;

class SaveOwnerOccupiedProperty
{
    public function __construct(
        private SaveAsset $saveAsset,
        private SaveLiability $saveLiability,
    ) {}

    /**
     * @param  iterable<LiabilityWithData>  $liabilityData
     * @param  Collection<array-key, Person>|Collection<array-key, Business>  $parties
     */
    public function __invoke(
        UpdateAssetData $assetData,
        iterable $liabilityData,
        UpdateAddressData $addressData,
        Application $application,
        Collection $parties = new Collection(),
        ?Asset $asset = null,
        bool $ownedOutright = false,
    ): Asset {
        $asset ??= Asset::create();
        $address = $asset->address ?: Address::create();

        $this->saveAsset->__invoke(
            application: $application,
            asset: $asset,
            assetData: $assetData->withKind(Kinds\Asset::ownerOccupied()),
        );

        $liabilities = collect($liabilityData)->map(fn ($data) => $this->saveLiability->__invoke(
            liability: $data->liability,
            application: $application,
            liabilityData: $data->liabilityData->withKind(Kinds\Liability::mortgageOwnerOccupied()),
            expenseData: $data->expenseData->withKind(Kinds\Expense::mortgageOwnerOccupied()),
        ));

        $liabilities->each(fn ($liability) => FinancialObject::from($asset)->addLiability(
            liability: $liability,
            attachedExpense: $liability->expenses->first()
        ));

        collect(FinancialObject::from($asset)->liabilities)
            ->reject(fn ($details) => collect($liabilities)->contains('id', $details->id))
            ->each(fn ($liability) => $liability->expenses()->delete())
            ->each(fn ($liability) => $liability->delete());

        $address
            ->application()->associate($application)
            ->update($addressData->toArray());

        AssetOwnership::make($asset)->setOwnedOutright($ownedOutright);

        return FinancialObject::from($asset->refresh())
            ->attachAddress($address)
            ->attachParties($parties)
            ->attachApplication($application)
            ->asset->refresh();
    }
}
