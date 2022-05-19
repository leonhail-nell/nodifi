<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self diminishingValue()
 * @method static self straightLine()
 *
 * @method static bool isDiminishingValue(int|string $value = null)
 * @method static bool isStraightLine(int|string $value = null)
 */
class TaxDepreciationMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'diminishingValue' => 'Diminishing Value',
            'straightLine' => 'Straight Line',
        ];
    }
}
