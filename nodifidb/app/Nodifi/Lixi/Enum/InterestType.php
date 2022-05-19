<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fixedRate()
 * @method static self variable()
 *
 * @method static bool isFixedRate(int|string $value = null)
 * @method static bool isVariable(int|string $value = null)
 */
class InterestType extends Enum
{
    protected static function values(): array
    {
        return [
            'fixedRate' => 'Fixed Rate',
            'variable' => 'Variable',
        ];
    }
}
