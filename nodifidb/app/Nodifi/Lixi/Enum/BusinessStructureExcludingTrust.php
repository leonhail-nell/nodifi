<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self company()
 * @method static self partnership()
 * @method static self soleTrader()
 *
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isSoleTrader(int|string $value = null)
 */
class BusinessStructureExcludingTrust extends Enum
{
    protected static function values(): array
    {
        return [
            'company' => 'Company',
            'partnership' => 'Partnership',
            'soleTrader' => 'Sole Trader',
        ];
    }
}
