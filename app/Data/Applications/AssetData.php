<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssetData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public string $address,
        public string $description,
        public string $descriptionOther,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public ?MoneyData $value,
        public string $make,
        public string $model,
        public string $yearOfManufacture,
        public MoneyData $amountFinanced,
        public MoneyData $amountOwing,
        public MoneyData $monthlyExpense,
    ) {
    }

    public static function fromAsset(Asset $asset): self
    {
        $liabilities = $asset->liabilities()->get();

        return new static(
            $asset->id,
            KindData::tryFrom($asset->kind),
            $asset->address?->fullAddress() ?: '',
            $asset->description ?: '',
            $asset->description_other ?: '',
            FinancialInstitution::tryFrom($asset->financial_institution),
            $asset->other_institution ?: '',
            MoneyData::from($asset->asset_value),
            $asset->make ?: '',
            $asset->model ?: '',
            $asset->year_of_manufacture ?: '',
            MoneyData::from($liabilities->sum('amount_financed')),
            MoneyData::from($liabilities->sum('amount_owing')),
            MoneyData::from($asset->monthlyExpensePayment()),
        );
    }
}
