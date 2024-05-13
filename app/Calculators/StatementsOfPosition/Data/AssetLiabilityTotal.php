<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssetLiabilityTotal extends Data
{
    public function __construct(
        public Money $assetTotal,
        public Money $liabilityTotal,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\StatementsOfPosition\Data\AssetLiability>  $assetLiabilities
     */
    public static function fromCollection(Collection $assetLiabilities): self
    {
        return new static(
            assetTotal: Money::make(0)->add(...$assetLiabilities->map->asset->map->amount->filter()),
            liabilityTotal: Money::make(0)->add(...$assetLiabilities->map->liability->map->amount->filter()),
        );
    }
}
