<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self basicVariable()
 * @method static self fixed()
 * @method static self split()
 * @method static self standardVariable()
 *
 * @method static bool isBasicVariable(int|string $value = null)
 * @method static bool isFixed(int|string $value = null)
 * @method static bool isSplit(int|string $value = null)
 * @method static bool isStandardVariable(int|string $value = null)
 */
class InterestRateType extends Enum
{
    protected static function values(): array
    {
        return [
            'basicVariable' => 'Basic Variable',
            'fixed' => 'Fixed',
            'split' => 'Split',
            'standardVariable' => 'Standard Variable',
        ];
    }
}
