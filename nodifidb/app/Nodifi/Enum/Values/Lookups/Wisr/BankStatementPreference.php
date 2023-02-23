<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use Spatie\Enum\Enum;

/**
 * @method static self creditSense()
 * @method static self illion()
 * @method static self pdf()
 * @method static bool isCreditSense(int|string $value = null)
 * @method static bool isIllion(int|string $value = null)
 * @method static bool isPdf(int|string $value = null)
 */
class BankStatementPreference extends Enum
{
    protected static function values(): array
    {
        return [
            'creditSense' => 'credit-sense',
        ];
    }
}
