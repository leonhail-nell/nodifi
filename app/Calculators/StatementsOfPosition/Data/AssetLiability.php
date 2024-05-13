<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssetLiability extends Data
{
    public function __construct(
        public AssetLiabilityValue $asset,
        public AssetLiabilityValue $liability,
    ) {
    }

    public function isEmptyRow(): bool
    {
        return is_null($this->asset->amount) && is_null($this->liability->amount);
    }
}
