<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self first()
 * @method static self fourth()
 * @method static self last()
 * @method static self second()
 * @method static self third()
 *
 * @method static bool isFirst(int|string $value = null)
 * @method static bool isFourth(int|string $value = null)
 * @method static bool isLast(int|string $value = null)
 * @method static bool isSecond(int|string $value = null)
 * @method static bool isThird(int|string $value = null)
 */
class Week extends Enum
{
    protected static function values(): array
    {
        return [
            'first' => 'First',
            'fourth' => 'Fourth',
            'last' => 'Last',
            'second' => 'Second',
            'third' => 'Third',
        ];
    }
}
