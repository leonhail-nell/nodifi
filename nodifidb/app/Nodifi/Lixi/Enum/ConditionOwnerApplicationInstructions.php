<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicant()
 * @method static self borrowersSolicitor()
 * @method static self branch()
 * @method static self broker()
 * @method static self loanOfficer()
 * @method static self settlementAgent()
 *
 * @method static bool isApplicant(int|string $value = null)
 * @method static bool isBorrowersSolicitor(int|string $value = null)
 * @method static bool isBranch(int|string $value = null)
 * @method static bool isBroker(int|string $value = null)
 * @method static bool isLoanOfficer(int|string $value = null)
 * @method static bool isSettlementAgent(int|string $value = null)
 */
class ConditionOwnerApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'applicant' => 'Applicant',
            'borrowersSolicitor' => "Borrower's Solicitor",
            'branch' => 'Branch',
            'broker' => 'Broker',
            'loanOfficer' => 'Loan Officer',
            'settlementAgent' => 'Settlement Agent',
        ];
    }
}
