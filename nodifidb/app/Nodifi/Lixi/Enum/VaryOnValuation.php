<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self cashReserve()
 * @method static self instalments()
 * @method static self lumpSum()
 *
 * @method static bool isCashReserve(int|string $value = null)
 * @method static bool isInstalments(int|string $value = null)
 * @method static bool isLumpSum(int|string $value = null)
 */
class VaryOnValuation extends Enum
{
    protected static function values(): array
    {
        return [
            'cashReserve' => 'Cash Reserve',
            'instalments' => 'Instalments',
            'lumpSum' => 'Lump Sum',
        ];
    }
}
