<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self depositAccount()
 * @method static self facilityDrawdown()
 * @method static self lease()
 * @method static self loan()
 * @method static self loanVariation()
 * @method static self overdraft()
 * @method static self prequalification()
 * @method static self unsecured()
 *
 * @method static bool isDepositAccount(int|string $value = null)
 * @method static bool isFacilityDrawdown(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isLoan(int|string $value = null)
 * @method static bool isLoanVariation(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isPrequalification(int|string $value = null)
 * @method static bool isUnsecured(int|string $value = null)
 */
class ApplicationType extends Enum
{
    protected static function values(): array
    {
        return [
            'depositAccount' => 'Deposit Account',
            'facilityDrawdown' => 'Facility Drawdown',
            'lease' => 'Lease',
            'loan' => 'Loan',
            'loanVariation' => 'Loan Variation',
            'overdraft' => 'Overdraft',
            'prequalification' => 'Prequalification',
            'unsecured' => 'Unsecured',
        ];
    }
}
