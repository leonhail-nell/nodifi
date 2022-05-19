<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self account()
 * @method static self addToLoanAmount()
 * @method static self cash()
 * @method static self cheque()
 * @method static self creditCard()
 * @method static self debitCard()
 * @method static self directCredit()
 * @method static self directDeposit()
 * @method static self fromSettlementProceeds()
 * @method static self includedInLoanAmount()
 *
 * @method static bool isAccount(int|string $value = null)
 * @method static bool isAddToLoanAmount(int|string $value = null)
 * @method static bool isCash(int|string $value = null)
 * @method static bool isCheque(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isDebitCard(int|string $value = null)
 * @method static bool isDirectCredit(int|string $value = null)
 * @method static bool isDirectDeposit(int|string $value = null)
 * @method static bool isFromSettlementProceeds(int|string $value = null)
 * @method static bool isIncludedInLoanAmount(int|string $value = null)
 */
class PayFeesFrom extends Enum
{
    protected static function values(): array
    {
        return [
            'account' => 'Account',
            'addToLoanAmount' => 'Add to Loan Amount',
            'cash' => 'Cash',
            'cheque' => 'Cheque',
            'creditCard' => 'Credit Card',
            'debitCard' => 'Debit Card',
            'directCredit' => 'Direct Credit',
            'directDeposit' => 'Direct Deposit',
            'fromSettlementProceeds' => 'From Settlement Proceeds',
            'includedInLoanAmount' => 'Included in Loan Amount',
        ];
    }
}
