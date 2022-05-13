<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self clean()
 * @method static self unknown()
 * @method static self warning()
 *
 * @method static self isClean(int|string $value = null)
 * @method static self isUnknown(int|string $value = null)
 * @method static self isWarning(int|string $value = null)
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
