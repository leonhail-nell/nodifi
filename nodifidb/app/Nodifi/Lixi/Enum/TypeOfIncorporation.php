<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self inc()
 * @method static self ltd()
 * @method static self nl()
 * @method static self ptyLtd()
 * @method static self isInc(int|string $value = null)
 * @method static self isLtd(int|string $value = null)
 * @method static self isNl(int|string $value = null)
 * @method static self isPtyLtd(int|string $value = null)
 */
class TypeOfIncorporation extends Enum
{
    protected static function values(): array
    {
        return [
            'inc' => 'Inc',
            'ltd' => 'Ltd',
            'nl' => 'NL',
            'pty' => 'Pty Ltd',
        ];
    }
}
