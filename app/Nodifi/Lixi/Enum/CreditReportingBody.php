<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self DAndB()
 * @method static self experian()
 * @method static self veda()
 * @method static bool isDAndB(int|string $value = null)
 * @method static bool isExperian(int|string $value = null)
 * @method static bool isVeda(int|string $value = null)
 */
class CreditReportingBody extends Enum
{
    protected static function values(): array
    {
        return [
            'DandB' => 'D and B',
            'experian' => 'Experian',
            'veda' => 'Veda',
        ];
    }
}
