<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self evenPrincipalPayments()
 * @method static self evenTotalPayments()
 * @method static self halfTheMonthlyAmountPaidInFortnightlyPayments()
 * @method static self minimumPayments()
 * @method static self outstandingBalanceBasedPayments()
 *
 * @method static bool isEvenPrincipalPayments(int|string $value = null)
 * @method static bool isEvenTotalPayments(int|string $value = null)
 * @method static bool isHalfTheMonthlyAmountPaidInFortnightlyPayments(int|string $value = null)
 * @method static bool isMinimumPayments(int|string $value = null)
 * @method static bool isOutstandingBalanceBasedPayments(int|string $value = null)
 */
class LoanPaymentScheduleType extends Enum
{
    protected static function values(): array
    {
        return [
            'evenPrincipalPayments' => 'Even Principal Payments',
            'evenTotalPayments' => 'Even Total Payments',
            'halfTheMonthlyAmountPaidInFortnightlyPayments' => 'Half the Monthly Amount Paid in Fortnightly Payments',
            'minimumPayments' => 'Minimum Payments',
            'outstandingBalanceBasedPayments' => 'Outstanding Balance Based Payments',
        ];
    }
}
