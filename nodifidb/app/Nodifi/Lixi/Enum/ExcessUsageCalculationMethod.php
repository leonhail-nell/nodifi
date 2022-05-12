<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self perAnnum()
 * @method static self perLoan()
 * @method static self perMonth()
 *
 * @method static self isPerAnnum(int|string $value = null)
 * @method static self isPerLoan(int|string $value = null)
 * @method static self isPerMonth(int|string $value = null)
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
