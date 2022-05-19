<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self employmentContract()
 * @method static self groupCertificate()
 * @method static self letterFromEmployer()
 * @method static self payslip()
 * @method static self taxReturn()
 *
 * @method static bool isEmploymentContract(int|string $value = null)
 * @method static bool isGroupCertificate(int|string $value = null)
 * @method static bool isLetterFromEmployer(int|string $value = null)
 * @method static bool isPayslip(int|string $value = null)
 * @method static bool isTaxReturn(int|string $value = null)
 */
class ProofCodePayg extends Enum
{
    protected static function values(): array
    {
        return [
            'employmentContract' => 'Employment Contract',
            'groupCertificate' => 'Group Certificate',
            'letterFromEmployer' => 'Letter from Employer',
            'payslip' => 'Payslip',
            'taxReturn' => 'Tax Return',
        ];
    }
}
