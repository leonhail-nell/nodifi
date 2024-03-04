<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Output extends Data
{
    public function __construct(
        #[DataCollectionOf(Applicant::class)]
        public DataCollection $applicants,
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
