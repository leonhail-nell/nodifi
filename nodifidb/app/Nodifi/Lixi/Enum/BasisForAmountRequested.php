<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self creditLimit()
 * @method static self outstandingBalance()
 *
 * @method static bool isCreditLimit(int|string $value = null)
 * @method static bool isOutstandingBalance(int|string $value = null)
 */
class BasisForAmountRequested extends Enum
{
    protected static function values(): array
    {
        return [
            'creditLimit' => 'Credit Limit',
            'outstandingBalance' => 'Outstanding Balance',
        ];
    }
}
