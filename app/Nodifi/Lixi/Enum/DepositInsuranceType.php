<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self financialClaimsScheme()
 * @method static self none()
 * @method static bool isFinancialClaimsScheme(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 */
class DepositInsuranceType extends Enum
{
    protected static function values(): array
    {
        return [
            'financialClaimsScheme' => 'Financial Claims Scheme',
            'none' => 'None',
        ];
    }
}
