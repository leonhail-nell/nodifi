<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class OwnerOccupiedPropertyFormData extends Data
{
    public function __construct(
        public $id,
        public Kinds\Asset $kind,
        public Money $value,
        public bool $isOwnedOutright,
        public ?AddressData $address,
        /** @var array<\App\ApplicationForms\AssetsAndLiabilities\Data\Responses\OwnerOccupiedPropertyLiabilityData> */
        public array $liabilities,
        /** @var array<string> $assignedTo */
        public array $assignedTo,
    ) {}

    public static function fromAsset(Asset $asset): self
    {
        $financialObjcet = FinancialObject::from($asset);

        return new self(
            id: $asset->id,
            kind: Kinds\Asset::from($asset->kind_id),
            value: Money::make($asset->asset_value),
            isOwnedOutright: AssetOwnership::make($asset)->isOwnedOutright(),
            address: AddressData::tryFrom($financialObjcet->address()),
            liabilities: $financialObjcet->liabilities
                ->map(OwnerOccupiedPropertyLiabilityData::fromLiability(...))
                ->all(),
            assignedTo: $financialObjcet->people()->pluck('id')->all(),
        );
    }
}
