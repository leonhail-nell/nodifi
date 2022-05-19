<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self met()
 * @method static self notMet()
 * @method static self partiallyMet()
 *
 * @method static bool isMet(int|string $value = null)
 * @method static bool isNotMet(int|string $value = null)
 * @method static bool isPartiallyMet(int|string $value = null)
 */
class ConditionResponseStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'met' => 'Met',
            'notMet' => 'Not Met',
            'partiallyMet' => 'Partially Met',
        ];
    }
}
