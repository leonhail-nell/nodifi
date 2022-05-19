<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self company()
 * @method static self partnership()
 * @method static self soleTrader()
 * @method static self trust()
 *
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isSoleTrader(int|string $value = null)
 * @method static bool isTrust(int|string $value = null)
 */
class BusinessStructureFull extends Enum
{
    protected static function values(): array
    {
        return [
            'company' => 'Company',
            'partnership' => 'Partnership',
            'soleTrader' => 'Sole Trader',
            'trust' => 'Trust',
        ];
    }
}
