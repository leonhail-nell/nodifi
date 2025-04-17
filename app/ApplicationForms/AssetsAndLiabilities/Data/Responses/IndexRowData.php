<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\ApplicationForms\AssetsAndLiabilities\AssetKindsMap;
use App\ApplicationForms\AssetsAndLiabilities\LiabilityKindsMap;
use App\Data\Data;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexRowData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $kind,
        public string $details1,
        public string $details2,
        public string $details3,
        /** @var \App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexOwnerData[] $owners */
        public array $owners,
        /** @var \App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexSplitData[] $splits */
        public array $splits,
        public Money $assetValue,
        public Money $borrowed,
        public Money $owing,
        public Money $monthlyExpense,
        public bool $toBePaidOut,
        public bool $isUnmappedLiability,
    ) {}

    public static function fromFinancialObject(FinancialObject $financialObject): self
    {
        return new self(
            id: $financialObject->asset?->id ?? $financialObject->liabilities->first()?->id,
            kind: $financialObject->asset?->kind?->id ?? $financialObject->liabilities->first()?->kind?->id,
            details1: $financialObject->asset?->kind?->name ?: $financialObject->liabilities->first()?->kind?->name ?: '',
            details2: static::description($financialObject),
            details3: $financialObject->asset->financial_institution ?? $financialObject->liabilities->map->financial_institution_name->join(', '),
            owners: $financialObject->people()
                ->map(IndexOwnerData::fromPerson(...))
                ->all(),
            splits: $financialObject->liabilities->count() > 1
                ? $financialObject->liabilities
                    ->map(IndexSplitData::fromLiability(...))
                    ->all()
                : [],
            assetValue: Money::make($financialObject->asset?->asset_value),
            borrowed: Money::make($financialObject->liabilities->sum(fn (Liability $l) => $l->amount_borrowed->toFloat())),
            owing: Money::make($financialObject->liabilities->sum->amount_owing),
            monthlyExpense: Money::make(0)->add(...$financialObject->expenses->map->monthly_amount),
            toBePaidOut: $financialObject->liabilities->filter->isToBePaidOut()->isNotEmpty(),
            isUnmappedLiability: is_null($financialObject->asset) && $financialObject->liabilities->contains->isSecured(),
        );
    }

    private static function description(FinancialObject $financialObject): string
    {
        $asset = $financialObject->asset;
        $liability = $financialObject->liabilities->first();

        return match (true) {
            $asset?->hasKind(...AssetKindsMap::vehicles()) => sprintf(
                '%s %s %s',
                $asset->year_of_manufacture ?: 'Unknown Year',
                $asset->make ?: 'Unknown Make',
                $asset->model ?: 'Unknown Model'
            ),
            $asset?->hasKind(...AssetKindsMap::property()) => $financialObject->address()?->fullAddress() ?: '',
            $liability?->hasKind(...LiabilityKindsMap::otherLoans()) => $liability->description_other ?: '',
            $liability?->hasKind(...LiabilityKindsMap::otherLiabilities()) => $liability->description_other ?: '',
            default => $financialObject->asset?->asset_description ?: ''
        };
    }
}
