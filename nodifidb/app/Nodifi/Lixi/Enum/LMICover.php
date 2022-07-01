<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self full()
 * @method static self none()
 * @method static self partial()
 *
 * @method static bool isFull(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 * @method static bool isPartial(int|string $value = null)
 */
class LMICover extends Enum
{
    protected static function values(): array
    {
        return [
            'full' => 'Full',
            'none' => 'None',
            'partial' => 'Partial',
        ];
    }
}
