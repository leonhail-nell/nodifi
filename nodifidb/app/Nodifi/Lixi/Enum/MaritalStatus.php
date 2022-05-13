<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self deFacto()
 * @method static self divorced()
 * @method static self married()
 * @method static self separated()
 * @method static self single()
 * @method static self unknown()
 * @method static self widowed()
 *
 * @method static self isDeFacto(int|string $value = null)
 * @method static self isDivorced(int|string $value = null)
 * @method static self isMarried(int|string $value = null)
 * @method static self isSeparated(int|string $value = null)
 * @method static self isSingle(int|string $value = null)
 * @method static self isUnknown(int|string $value = null)
 * @method static self isWidowed(int|string $value = null)
 */
class MaritalStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'deFacto' => 'De Facto',
            'divorced' => 'Divorced',
            'married' => 'Married',
            'separated' => 'Separated',
            'single' => 'Single',
            'unknown' => 'Unknown',
            'widowed' => 'Widowed',
        ];
    }
}
