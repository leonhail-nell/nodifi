<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self balanceIncrease()
 * @method static self changeAuthorityToOperate()
 * @method static self changeRepaymentAccount()
 * @method static self changeRepaymentDate()
 * @method static self limitIncrease()
 * @method static self reduceLimit()
 *
 * @method static bool isBalanceIncrease(int|string $value = null)
 * @method static bool isChangeAuthorityToOperate(int|string $value = null)
 * @method static bool isChangeRepaymentAccount(int|string $value = null)
 * @method static bool isChangeRepaymentDate(int|string $value = null)
 * @method static bool isLimitIncrease(int|string $value = null)
 * @method static bool isReduceLimit(int|string $value = null)
 */
class VariationType extends Enum
{
    protected static function values(): array
    {
        return [
            'balanceIncrease' => 'Balance Increase',
            'changeAuthorityToOperate' => 'Change Authority to Operate',
            'changeRepaymentAccount' => 'Change Repayment Account',
            'changeRepaymentDate' => 'Change Repayment Date',
            'limitIncrease' => 'Limit Increase',
            'reduceLimit' => 'Reduce Limit',
        ];
    }
}
