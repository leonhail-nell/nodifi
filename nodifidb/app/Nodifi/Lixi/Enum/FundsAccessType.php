<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self lineOfCredit()
 * @method static self none()
 * @method static self offset()
 * @method static self redraw()
 *
 * @method static bool isLineOfCredit(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 * @method static bool isOffset(int|string $value = null)
 * @method static bool isRedraw(int|string $value = null)
 */
class FundsAccessType extends Enum
{
    protected static function values(): array
    {
        return [
            'lineOfCredit' => 'Line of Credit',
            'none' => 'None',
            'offset' => 'Offset',
            'redraw' => 'Redraw',
        ];
    }
}
