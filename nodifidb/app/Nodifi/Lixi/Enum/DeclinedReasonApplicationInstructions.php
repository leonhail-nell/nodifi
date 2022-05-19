<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self affordability()
 * @method static self creditHistory()
 * @method static self employmentSecurity()
 * @method static self levelOfDebt()
 * @method static self security()
 *
 * @method static bool isAffordability(int|string $value = null)
 * @method static bool isCreditHistory(int|string $value = null)
 * @method static bool isEmploymentSecurity(int|string $value = null)
 * @method static bool isLevelOfDebt(int|string $value = null)
 * @method static bool isSecurity(int|string $value = null)
 */
class DeclinedReasonApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'affordability' => 'Affordability',
            'creditHistory' => 'Credit History',
            'employmentSecurity' => 'Employment Security',
            'levelOfDebt' => 'Level of Debt',
            'security' => 'Security',
        ];
    }
}
