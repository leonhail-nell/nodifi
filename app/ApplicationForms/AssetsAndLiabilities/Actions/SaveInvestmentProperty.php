<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateIncomeData;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Illuminate\Support\Collection;

class SaveInvestmentProperty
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
        ?UpdateIncomeData $incomeData = null,
        Collection $parties = new Collection(),
        ?Asset $asset = null,
    ): Asset {
        $asset ??= Asset::create();
        $address = $asset->address ?: Address::create();

        $this->saveAsset->__invoke(
            application: $application,
            asset: $asset,
            assetData: $assetData->withKind(Kinds\Asset::investmentProperty()),
        );

        $liabilities = collect($liabilityData)->map(fn ($data) => $this->saveLiability->__invoke(
            liability: $data->liability,
            application: $application,
            liabilityData: $data->liabilityData,
            expenseData: $data->expenseData,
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

        AssetOwnership::make($asset)->setOwnedOutright(false);
        FinancialObject::from($asset->refresh())
            ->attachAddress($address)
            ->attachParties($parties)
            ->attachApplication($application)
            ->asset->refresh();

        if (filled($incomeData)) {
            $income = tap($asset->incomes->first() ?: $application->incomes()->create())->update([
                ...$incomeData->toArray(),
                'income_situation' => (string) IncomeSituation::current(),
                'kind_id' => (string) Kinds\Income::rentalIncome(),
            ]);

            FinancialObject::from($asset)->addIncome($income);
            IncomeSplit::make($income->refresh())->split();
        }

        if (is_null($incomeData)) {
            $asset->incomes()->delete();
        }

        return $asset->refresh();
    }
}
