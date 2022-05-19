<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self DAndB()
 * @method static self experian()
 * @method static self veda()
 *
 * @method static bool isDAndB(int|string $value = null)
 * @method static bool isExperian(int|string $value = null)
 * @method static bool isVeda(int|string $value = null)
 */
class CreditReportingBody extends Enum
{
    protected static function values(): array
    {
        return [
            'experian' => 'Experian',
            'veda' => 'Veda',
        ];
    }
}
