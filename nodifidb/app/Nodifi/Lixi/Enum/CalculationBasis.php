<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self balance()
 * @method static self limit()
 *
 * @method static bool isBalance(int|string $value = null)
 * @method static bool isLimit(int|string $value = null)
 */
class CalculationBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'balance' => 'Balance',
            'limit' => 'Limit',
        ];
    }
}
