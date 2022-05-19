<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self accountant()
 * @method static self bankInternalTeam()
 * @method static self branch()
 * @method static self loanWriter()
 * @method static self myself()
 * @method static self other()
 * @method static self solicitor()
 *
 * @method static bool isAccountant(int|string $value = null)
 * @method static bool isBankInternalTeam(int|string $value = null)
 * @method static bool isBranch(int|string $value = null)
 * @method static bool isLoanWriter(int|string $value = null)
 * @method static bool isMyself(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSolicitor(int|string $value = null)
 */
class SendDocumentsToPerson extends Enum
{
    protected static function values(): array
    {
        return [
            'accountant' => 'Accountant',
            'bankInternalTeam' => 'Bank Internal Team',
            'branch' => 'Branch',
            'loanWriter' => 'Loan Writer',
            'myself' => 'Myself',
            'other' => 'Other',
            'solicitor' => 'Solicitor',
        ];
    }
}
