<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isAustraliaPost(int|string $value = null)
 * @method static self isBpay(int|string $value = null)
 * @method static self isCreditCard(int|string $value = null)
 * @method static self isDirectDebitExistingAccount(int|string $value = null)
 * @method static self isDirectDebitNewAccount(int|string $value = null)
 * @method static self isDirectSalaryCredit(int|string $value = null)
 * @method static self isFundsTransfer(int|string $value = null)
 * @method static self isLenderBranch(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isStaffPay(int|string $value = null)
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
