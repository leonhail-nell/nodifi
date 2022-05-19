<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self aboveGround()
 * @method static self inground()
 *
 * @method static bool isAboveGround(int|string $value = null)
 * @method static bool isInground(int|string $value = null)
 */
class PoolType extends Enum
{
    protected static function values(): array
    {
        return [
            'aboveGround' => 'Above Ground',
            'inground' => 'Inground',
        ];
    }
}
