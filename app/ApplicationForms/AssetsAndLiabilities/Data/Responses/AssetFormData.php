<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AssetFormData extends Data
{
    public function __construct(
        public string $id,
        public Kinds\Asset $kind,
        public Money $value,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public string $description,
        /** @var array<string> $assignedTo */
        public array $assignedTo,
    ) {
    }

    public static function fromAsset(Asset $asset): self
    {
        return new self(
            id: $asset->id,
            kind: Kinds\Asset::from($asset->kind_id),
            value: Money::make($asset->asset_value),
            financialInstitution: FinancialInstitution::whenFilled($asset->financial_institution),
            otherInstitution: $asset->other_institution ?: '',
            description: $asset->asset_description ?: '',
            assignedTo: $asset->people->pluck('id')->all(),
        );
    }
}
