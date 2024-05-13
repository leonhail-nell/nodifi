<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Output extends Data
{
    #[Computed]
    public Money $assetsAmount;

    #[Computed]
    public Money $liabilitiesAmount;

    #[Computed]
    public Money $netPosition;

    public function __construct(
        public AssetLiabilityTotal $cash,
        public AssetLiabilityTotal $property,
        public AssetLiabilityTotal $investment,
        public AssetLiabilityTotal $vehicle,
        public AssetLiabilityTotal $business,
        public AssetLiabilityTotal $other,
    ) {
        $totals = collect([
            $this->cash,
            $this->property,
            $this->investment,
            $this->vehicle,
            $this->business,
            $this->other,
        ]);

        $this->assetsAmount = Money::make(0)->add(...$totals->map->assetTotal);
        $this->liabilitiesAmount = Money::make(0)->add(...$totals->map->liabilityTotal);
        $this->netPosition = $this->assetsAmount->minus($this->liabilitiesAmount);
    }
}
