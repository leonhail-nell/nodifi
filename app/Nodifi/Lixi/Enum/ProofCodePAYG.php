<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self employmentContract()
 * @method static self groupCertificate()
 * @method static self letterFromEmployer()
 * @method static self payslip()
 * @method static self taxReturn()
 * @method static bool isEmploymentContract(int|string $value = null)
 * @method static bool isGroupCertificate(int|string $value = null)
 * @method static bool isLetterFromEmployer(int|string $value = null)
 * @method static bool isPayslip(int|string $value = null)
 * @method static bool isTaxReturn(int|string $value = null)
 */
class ProofCodePAYG extends Enum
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

    public function toNodifi(): ?string
    {
        return [
            'employmentContract' => 'Full Documentation',
            'groupCertificate' => 'Full Documentation',
            'letterFromEmployer' => 'Full Documentation',
            'payslip' => 'Self Declaration',
            'taxReturn' => 'Full Documentation',
        ][$this->label] ?? $this->value;
    }
}
