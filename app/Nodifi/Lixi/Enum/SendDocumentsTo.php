<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self accountant()
 * @method static self all()
 * @method static self applicant()
 * @method static self bankInternalTeam()
 * @method static self branch()
 * @method static self loanWriter()
 * @method static self other()
 * @method static self solicitor()
 * @method static bool isAccountant(int|string $value = null)
 * @method static bool isAll(int|string $value = null)
 * @method static bool isApplicant(int|string $value = null)
 * @method static bool isBankInternalTeam(int|string $value = null)
 * @method static bool isBranch(int|string $value = null)
 * @method static bool isLoanWriter(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSolicitor(int|string $value = null)
 */
class SendDocumentsTo extends Enum
{
    protected static function values(): array
    {
        return [
            'accountant' => 'Accountant',
            'all' => 'All',
            'applicant' => 'Applicant',
            'bankInternalTeam' => 'Bank Internal Team',
            'branch' => 'Branch',
            'loanWriter' => 'Loan Writer',
            'other' => 'Other',
            'solicitor' => 'Solicitor',
        ];
    }
}
