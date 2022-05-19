<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self familyTrust()
 * @method static self protective()
 * @method static self SMSF()
 * @method static self securityTrust()
 * @method static self tradingTrust()
 *
 * @method static bool isFamilyTrust(int|string $value = null)
 * @method static bool isProtective(int|string $value = null)
 * @method static bool isSMSF(int|string $value = null)
 * @method static bool isSecurityTrust(int|string $value = null)
 * @method static bool isTradingTrust(int|string $value = null)
 */
class TrustPurpose extends Enum
{
    protected static function values(): array
    {
        return [
            'familyTrust' => 'Family Trust',
            'protective' => 'Protective',
            'securityTrust' => 'Security Trust',
            'tradingTrust' => 'Trading Trust',
        ];
    }
}
