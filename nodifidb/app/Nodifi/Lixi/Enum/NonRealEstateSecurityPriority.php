<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self firstSecurityInterest()
 * @method static self secondSecurityInterest()
 * @method static self thirdSecurityInterest()
 *
 * @method static bool isFirstSecurityInterest(int|string $value = null)
 * @method static bool isSecondSecurityInterest(int|string $value = null)
 * @method static bool isThirdSecurityInterest(int|string $value = null)
 */
class NonRealEstateSecurityPriority extends Enum
{
    protected static function values(): array
    {
        return [
            'firstSecurityInterest' => 'First Security Interest',
            'secondSecurityInterest' => 'Second Security Interest',
            'thirdSecurityInterest' => 'Third Security Interest',
        ];
    }
}
