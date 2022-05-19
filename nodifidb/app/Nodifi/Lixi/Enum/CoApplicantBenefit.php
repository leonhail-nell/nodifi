<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self noSubstantialBenefit()
 * @method static self noSubstantialBenefitAndProceed()
 * @method static self substantialBenefit()
 *
 * @method static bool isNoSubstantialBenefit(int|string $value = null)
 * @method static bool isNoSubstantialBenefitAndProceed(int|string $value = null)
 * @method static bool isSubstantialBenefit(int|string $value = null)
 */
class CoApplicantBenefit extends Enum
{
    protected static function values(): array
    {
        return [
            'noSubstantialBenefit' => 'No Substantial Benefit',
            'noSubstantialBenefitAndProceed' => 'No Substantial Benefit and Proceed',
            'substantialBenefit' => 'Substantial Benefit',
        ];
    }
}
