<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self minimumPayments()
 * @method static self minimumPaymentsPlusOverLimit()
 *
 * @method static bool isMinimumPayments(int|string $value = null)
 * @method static bool isMinimumPaymentsPlusOverLimit(int|string $value = null)
 */
class LoanPaymentScheduleType extends Enum
{
    protected static function values(): array
    {
        return [
            'minimumPayments' => 'Minimum Payments',
            'minimumPaymentsPlusOverLimit' => 'Minimum Payments Plus Over Limit',
        ];
    }
}
