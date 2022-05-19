<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self inc()
 * @method static self ltd()
 * @method static self NL()
 * @method static self ptyLtd()
 *
 * @method static bool isInc(int|string $value = null)
 * @method static bool isLtd(int|string $value = null)
 * @method static bool isNL(int|string $value = null)
 * @method static bool isPtyLtd(int|string $value = null)
 */
class TypeOfIncorporation extends Enum
{
    protected static function values(): array
    {
        return [
            'inc' => 'Inc',
            'ltd' => 'Ltd',
            'ptyLtd' => 'Pty Ltd',
        ];
    }
}
