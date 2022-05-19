<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self estimatedMarketValue()
 * @method static self purchasePrice()
 *
 * @method static bool isEstimatedMarketValue(int|string $value = null)
 * @method static bool isPurchasePrice(int|string $value = null)
 */
class LandValueEstimateBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'estimatedMarketValue' => 'Estimated Market Value',
            'purchasePrice' => 'Purchase Price',
        ];
    }
}
