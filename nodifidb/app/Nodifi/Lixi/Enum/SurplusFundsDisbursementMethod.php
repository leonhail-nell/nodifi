<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bankCheque()
 * @method static self bpay()
 * @method static self existingDirectDebitAccount()
 * @method static self existingOtherAccount()
 * @method static self newAccount()
 * @method static self redraw()
 *
 * @method static bool isBankCheque(int|string $value = null)
 * @method static bool isBpay(int|string $value = null)
 * @method static bool isExistingDirectDebitAccount(int|string $value = null)
 * @method static bool isExistingOtherAccount(int|string $value = null)
 * @method static bool isNewAccount(int|string $value = null)
 * @method static bool isRedraw(int|string $value = null)
 */
class SurplusFundsDisbursementMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'bankCheque' => 'Bank Cheque',
            'bpay' => 'Bpay',
            'existingDirectDebitAccount' => 'Existing Direct Debit Account',
            'existingOtherAccount' => 'Existing Other Account',
            'newAccount' => 'New Account',
            'redraw' => 'Redraw',
        ];
    }
}
