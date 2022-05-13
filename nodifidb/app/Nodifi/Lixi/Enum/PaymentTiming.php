<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self inAdvance()
 * @method static self inArrears()
 *
 * @method static self isInAdvance(int|string $value = null)
 * @method static self isInArrears(int|string $value = null)
 */
class PaymentTiming extends Enum
{
    protected static function values(): array
    {
        return [
            'inAdvance' => 'In Advance',
            'inArrears' => 'In Arrears',
        ];
    }
}
