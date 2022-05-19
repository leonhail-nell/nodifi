<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self australiaPost()
 * @method static self bpay()
 * @method static self creditCard()
 * @method static self directDebitExistingAccount()
 * @method static self directDebitNewAccount()
 * @method static self directSalaryCredit()
 * @method static self fundsTransfer()
 * @method static self lenderBranch()
 * @method static self other()
 * @method static self staffPay()
 *
 * @method static bool isAustraliaPost(int|string $value = null)
 * @method static bool isBpay(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isDirectDebitExistingAccount(int|string $value = null)
 * @method static bool isDirectDebitNewAccount(int|string $value = null)
 * @method static bool isDirectSalaryCredit(int|string $value = null)
 * @method static bool isFundsTransfer(int|string $value = null)
 * @method static bool isLenderBranch(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isStaffPay(int|string $value = null)
 */
class ProposedRepaymentMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'australiaPost' => 'Australia Post',
            'bpay' => 'Bpay',
            'creditCard' => 'Credit Card',
            'directDebitExistingAccount' => 'Direct Debit Existing Account',
            'directDebitNewAccount' => 'Direct Debit New Account',
            'directSalaryCredit' => 'Direct Salary Credit',
            'fundsTransfer' => 'Funds Transfer',
            'lenderBranch' => 'Lender Branch',
            'other' => 'Other',
            'staffPay' => 'Staff Pay',
        ];
    }
}
