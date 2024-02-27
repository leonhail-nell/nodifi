<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Asset;
use App\Nodifi\Money\Money;

class AssetData extends Data
{
    public function __construct(
        public Money $assetValue,
    ) {
    }

    public static function fromAsset(Asset $asset)
    {
        return new static(
            assetValue: Money::make($asset->asset_value)
        );
    }
}
