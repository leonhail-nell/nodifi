<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Enum\Polar;

/**
 * @method static self yes()
 * @method static self no()
 * @method static self partial()
 *
 * @method static bool isYes(int|string $value = null)
 * @method static bool isNo(int|string $value = null)
 * @method static bool isPartial(int|string $value = null)
 */
class ClearingFromThisLoan extends Polar
{
    protected static function values(): array
    {
        return array_merge(parent::values(), [
            'partial' => 'Partial',
        ]);
    }
}
