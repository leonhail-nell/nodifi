<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self advance()
 * @method static self arrears()
 * @method static bool isAdvance(int|string $value = null)
 * @method static bool isArrears(int|string $value = null)
 */
class PaymentMode extends Enum
{
    protected static function values(): array
    {
        return [
            'advance' => 'Advance',
            'arrears' => 'Arrears',
        ];
    }
}
