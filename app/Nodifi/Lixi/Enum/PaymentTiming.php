<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self inAdvance()
 * @method static self inArrears()
 * @method static bool isInAdvance(int|string $value = null)
 * @method static bool isInArrears(int|string $value = null)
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
