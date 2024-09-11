<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Enums\Kind;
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
        public string $year,
        public string $make,
        public string $model,
        /** @var array<string> $assignedTo */
        public array $assignedTo,
        public Kind $assignedToKind,
        public ?LiabilityFormData $liability = null,
    ) {}

    public static function fromAsset(Asset $asset): self
    {
        return new self(
            id: $asset->id,
            kind: Kinds\Asset::from($asset->kind_id),
            value: Money::make($asset->asset_value),
            financialInstitution: FinancialInstitution::whenFilled($asset->financial_institution),
            otherInstitution: $asset->other_institution ?: '',
            description: $asset->asset_description ?: '',
            year: $asset->year_of_manufacture ?: '',
            make: $asset->make ?: '',
            model: $asset->model ?: '',
            assignedTo: $asset->isForPeople()
                ? $asset->people->pluck('id')->all()
                : $asset->businesses->pluck('id')->all(),
            assignedToKind: $asset->isForPeople()
                ? Kind::Person
                : Kind::Business,
            // This form supports up to one liability. Assets with multiple
            // liabilities are handled by other forms.
            liability: LiabilityFormData::tryFrom($asset->liabilities->first()),
        );
    }
}
