<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self clean()
 * @method static self unknown()
 * @method static self warning()
 *
 * @method static bool isClean(int|string $value = null)
 * @method static bool isUnknown(int|string $value = null)
 * @method static bool isWarning(int|string $value = null)
 */
class CreditStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'clean' => 'Clean',
            'unknown' => 'Unknown',
            'warning' => 'Warning',
        ];
    }
}
