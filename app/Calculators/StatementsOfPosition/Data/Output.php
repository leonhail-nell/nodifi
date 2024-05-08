<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Output extends Data
{
    public function __construct(
        #[DataCollectionOf(Asset::class)]
        public DataCollection $assets,
        #[DataCollectionOf(Liability::class)]
        public DataCollection $liabilities,
        #[DataCollectionOf(AssetTotal::class)]
        public DataCollection $assetTotals,
        #[DataCollectionOf(LiabilityTotal::class)]
        public DataCollection $liabilityTotals,
        public Money $netPosition,
        public Money $assetsAmount,
        public Money $liabilitiesAmount,
    ) {
    }
}
