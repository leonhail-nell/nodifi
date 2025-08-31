<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\ApplicationForms\AssetsAndLiabilities\AssetKindsMap;
use App\ApplicationForms\AssetsAndLiabilities\LiabilityKindsMap;
use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexApplicantData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public IndexTotalsData $totals,
        public IndexGroupedRowData $property,
        public IndexGroupedRowData $vehicles,
        public IndexGroupedRowData $cashInBank,
        public IndexGroupedRowData $otherInvestments,
        public IndexGroupedRowData $cardsAndCredit,
        public IndexGroupedRowData $otherLoans,
        public IndexGroupedRowData $otherLiabilities,
        public IndexGroupedRowData $homeContents,
        public ?KindData $kind = null,
        public bool $hasNoAssetsOrLiabilities = false,
    ) {}

    public static function fromHousehold(
        Person $primaryPerson,
        ?Person $secondaryPerson,
    ): ?self {
        if (is_null($secondaryPerson)) {
            return null;
        }

        $assets = $primaryPerson->assets
            ->concat($secondaryPerson->assets);

        $liabilities = $primaryPerson->liabilities
            ->concat($secondaryPerson->liabilities);

        return new self(
            name: 'Household',
            id: 'household',
            totals: IndexTotalsData::fromHousehold($primaryPerson, $secondaryPerson),
            property: self::group($assets->concat($liabilities), array_merge(AssetKindsMap::property(), LiabilityKindsMap::property())),
            vehicles: self::group($assets->concat($liabilities->reject->hasAsset()), array_merge(AssetKindsMap::vehicles(), LiabilityKindsMap::vehicles())),
            cashInBank: self::group($assets, AssetKindsMap::cashInBank()),
            otherInvestments: self::group($assets, AssetKindsMap::otherInvestmentsStockAndEquipment()),
            cardsAndCredit: self::group($liabilities, LiabilityKindsMap::cardsAndCredit()),
            otherLoans: self::group($liabilities, LiabilityKindsMap::otherLoans()),
            otherLiabilities: self::group($liabilities, LiabilityKindsMap::otherLiabilities()),
            homeContents: self::group($assets, AssetKindsMap::homeContents()),
            hasNoAssetsOrLiabilities: $assets->isEmpty() && $liabilities->isEmpty(),
        );
    }

    public static function fromPerson(?Person $person): ?self
    {
        if (is_null($person)) {
            return null;
        }

        /**
         * @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Asset|\App\Models\Application\Liability> $assetsLiabilities
         */
        $assetsLiabilities = $person->assets
            ->concat($person->liabilities);

        return new self(
            name: $person->display_name,
            id: $person->id,
            kind: KindData::tryFrom($person->parentParts->first()?->kind),
            totals: IndexTotalsData::fromPerson($person),
            property: self::group($assetsLiabilities, array_merge(AssetKindsMap::property(), LiabilityKindsMap::property())),
            vehicles: self::group($person->assets->concat($person->liabilities->reject->hasAsset()), array_merge(AssetKindsMap::vehicles(), LiabilityKindsMap::vehicles())),
            cashInBank: self::group($person->assets, AssetKindsMap::cashInBank()),
            otherInvestments: self::group($person->assets, AssetKindsMap::otherInvestmentsStockAndEquipment()),
            cardsAndCredit: self::group($person->liabilities, LiabilityKindsMap::cardsAndCredit()),
            otherLoans: self::group($person->liabilities, LiabilityKindsMap::otherLoans()),
            otherLiabilities: self::group($person->liabilities, LiabilityKindsMap::otherLiabilities()),
            homeContents: self::group($person->assets, AssetKindsMap::homeContents()),
            hasNoAssetsOrLiabilities: $assetsLiabilities->isEmpty(),
        );
    }

    public static function fromBusiness(Business $business): self
    {
        /**
         * @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Asset|\App\Models\Application\Liability> $assetsLiabilities
         */
        $assetsLiabilities = $business->assets
            ->concat($business->liabilities);

        return new self(
            name: $business->display_name,
            id: $business->id,
            kind: KindData::tryFrom($business->parentParts->first()?->kind),
            totals: IndexTotalsData::fromBusiness($business),
            property: self::group($assetsLiabilities, array_merge(AssetKindsMap::property(), LiabilityKindsMap::property())),
            vehicles: self::group($business->assets->concat($business->liabilities->reject->hasAsset()), array_merge(AssetKindsMap::vehicles(), LiabilityKindsMap::vehicles())),
            cashInBank: self::group($business->assets, AssetKindsMap::cashInBank()),
            otherInvestments: self::group($business->assets, AssetKindsMap::otherInvestmentsStockAndEquipment()),
            cardsAndCredit: self::group($business->liabilities, LiabilityKindsMap::cardsAndCredit()),
            otherLoans: self::group($business->liabilities, LiabilityKindsMap::otherLoans()),
            otherLiabilities: self::group($business->liabilities, LiabilityKindsMap::otherLiabilities()),
            homeContents: self::group($business->assets, AssetKindsMap::homeContents()),
            hasNoAssetsOrLiabilities: $assetsLiabilities->isEmpty(),
        );
    }

    private static function group(Collection $assetsOrLiabilities, iterable $kinds): IndexGroupedRowData
    {
        return IndexGroupedRowData::fromFinancialObjects(
            ...FinancialObject::collection(...$assetsOrLiabilities->filter->hasKind(...$kinds))
        );
    }
}
