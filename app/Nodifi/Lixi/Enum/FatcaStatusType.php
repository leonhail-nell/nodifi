<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self deemedCompliantFI()
 * @method static self exceptedFI()
 * @method static self exemptBeneficialOwner()
 * @method static self GIINAppliedForButNotYetIssued()
 * @method static self nonParticipatingFI()
 * @method static self nonReportingIGAFI()
 * @method static self USFinancialInstitution()
 * @method static bool isDeemedCompliantFI(int|string $value = null)
 * @method static bool isExceptedFI(int|string $value = null)
 * @method static bool isExemptBeneficialOwner(int|string $value = null)
 * @method static bool isGIINAppliedForButNotYetIssued(int|string $value = null)
 * @method static bool isNonParticipatingFI(int|string $value = null)
 * @method static bool isNonReportingIGAFI(int|string $value = null)
 * @method static bool isUSFinancialInstitution(int|string $value = null)
 */
class FatcaStatusType extends Enum
{
    protected static function values(): array
    {
        return [
            'deemedCompliantFI' => 'Deemed Compliant FI',
            'exceptedFI' => 'Excepted FI',
            'exemptBeneficialOwner' => 'Exempt Beneficial Owner',
            'GIINAppliedforbutNotyetIssued' => 'GIIN Applied for but Not yet Issued',
            'nonParticipatingFI' => 'Non Participating FI',
            'nonReportingIGAFI' => 'Non Reporting IGA FI',
            'USFinancialInstitution' => 'US Financial Institution',
        ];
    }
}
