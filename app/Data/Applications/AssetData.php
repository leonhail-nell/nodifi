<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class AssetData extends Data
{
    public function __construct(
        public int $id,
        public ?KindData $kind,
        public ?AddressData $address,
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
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $owners,
        #[DataCollectionOf(LiabilityData::class)]
        public DataCollection $liabilities,
        #[DataCollectionOf(ExpenseData::class)]
        public DataCollection $expenses,
    ) {
    }

    public static function fromAsset(Asset $asset): AssetData
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\LiabilityData> */
        $liabilities = LiabilityData::collection($asset->liabilities);

        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\ExpenseData> */
        $expenses = ExpenseData::collection($asset->expenses);

        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\PersonData> */
        $people = PersonData::collection($asset->people);

        return new self(
            $asset->id,
            $asset->kind ? KindData::from($asset->kind) : null,
            $asset->address ? AddressData::from($asset->address) : null,
            $asset->description ?: '',
            $asset->description_other ?: '',
            FinancialInstitution::tryFrom($asset->financial_institution),
            $asset->other_institution ?: '',
            MoneyData::from($asset->asset_value),
            $asset->make ?: '',
            $asset->model ?: '',
            $asset->year_of_manufacture ?: '',
            MoneyData::from($asset->liabilities->sum('amouint_financed')),
            MoneyData::from($asset->liabilities->sum('amount_owing')),
            MoneyData::from($asset->monthlyExpensePayment()),
            $people,
            $liabilities,
            $expenses,
        );
    }
}
