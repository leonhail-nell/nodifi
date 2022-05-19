<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self incomeOnly()
 * @method static self incomeAndSecurity()
 * @method static self securityOnly()
 *
 * @method static bool isIncomeOnly(int|string $value = null)
 * @method static bool isIncomeAndSecurity(int|string $value = null)
 * @method static bool isSecurityOnly(int|string $value = null)
 */
class LendingGuaranteeType extends Enum
{
    protected static function values(): array
    {
        return [
            'incomeOnly' => 'Income Only',
            'incomeAndSecurity' => 'Income and Security',
            'securityOnly' => 'Security Only',
        ];
    }
}
