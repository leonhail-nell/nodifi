<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicantEstimate()
 * @method static self RPData()
 * @method static self tenancyAgreement()
 *
 * @method static bool isApplicantEstimate(int|string $value = null)
 * @method static bool isRPData(int|string $value = null)
 * @method static bool isTenancyAgreement(int|string $value = null)
 */
class RentalIncomeBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'applicantEstimate' => 'Applicant Estimate',
            'tenancyAgreement' => 'Tenancy Agreement',
        ];
    }
}
