<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self completedConstructionValue()
 * @method static self currentMarketValue()
 *
 * @method static bool isCompletedConstructionValue(int|string $value = null)
 * @method static bool isCurrentMarketValue(int|string $value = null)
 */
class EstimateMethodology extends Enum
{
    protected static function values(): array
    {
        return [
            'completedConstructionValue' => 'Completed Construction Value',
            'currentMarketValue' => 'Current Market Value',
        ];
    }
}
