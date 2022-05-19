<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self perAnnum()
 * @method static self perLoan()
 * @method static self perMonth()
 *
 * @method static bool isPerAnnum(int|string $value = null)
 * @method static bool isPerLoan(int|string $value = null)
 * @method static bool isPerMonth(int|string $value = null)
 */
class ExcessUsageCalculationMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'perAnnum' => 'Per Annum',
            'perLoan' => 'Per Loan',
            'perMonth' => 'Per Month',
        ];
    }
}
