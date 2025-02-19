<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssetLiabilityValue extends Data
{
    public function __construct(
        public ?Money $amount,
        public ?string $description = '',
    ) {}

    public static function fromAsset(?Asset $asset): self
    {
        return new self(
            amount: Money::makeWhen($asset?->asset_value),
            description: $asset?->description ?: '',
        );
    }

    public static function fromLiability(?Liability $liability): self
    {
        return new self(
            amount: Money::makeWhen($liability?->amount_owing),
            description: $liability?->description ?: '',
        );
    }
}
