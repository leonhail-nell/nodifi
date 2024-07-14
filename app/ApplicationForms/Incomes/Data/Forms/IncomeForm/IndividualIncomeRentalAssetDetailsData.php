<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeRentalAssetDetailsData extends Data
{
    public function __construct(
        /** @var array<string> $assignedTo */
        public array $assignedTo,
        public ?Money $assetValue,
        public ?bool $ownedOutright,
        /** @var array<\App\ApplicationForms\Incomes\Data\Forms\IncomeForm\LiabilityDetailsData> $liabilityDetails */
        public array $liabilityDetails,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            assignedTo: $request->collect('individualIncomeRentalAssetDetails.assignedTo')->toArray(),
            assetValue: Money::makeWhen($request->input('individualIncomeRentalAssetDetails.assetValue')),
            ownedOutright: $request->input('individualIncomeRentalAssetDetails.ownedOutright'),
            liabilityDetails: LiabilityDetailsData::fromRequest($request)->all(),
        );
    }

    public static function fromIncome(Income $income): self
    {
        $financialObject = FinancialObject::from($income);

        return new static(
            assignedTo: $financialObject->people()->pluck('id')->toArray(),
            assetValue: Money::makeWhen($financialObject->asset?->asset_value),
            ownedOutright: $financialObject->asset
                ? AssetOwnership::make($financialObject->asset)->isOwnedOutright()
                : null,
            liabilityDetails: LiabilityDetailsData::fromIncome($income)->all(),
        );
    }
}
