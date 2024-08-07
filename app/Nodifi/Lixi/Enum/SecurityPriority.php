<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self firstMortgage()
 * @method static self firstSecurityInterest()
 * @method static self nonStandardSecurityInterest()
 * @method static self registeredSecurity()
 * @method static self secondMortgage()
 * @method static self secondSecurityInterest()
 * @method static self secondAfterDSH()
 * @method static self thirdMortgage()
 * @method static self thirdSecurityInterest()
 * @method static self unregisteredMortgage()
 * @method static bool isFirstMortgage(int|string $value = null)
 * @method static bool isFirstSecurityInterest(int|string $value = null)
 * @method static bool isNonStandardSecurityInterest(int|string $value = null)
 * @method static bool isRegisteredSecurity(int|string $value = null)
 * @method static bool isSecondMortgage(int|string $value = null)
 * @method static bool isSecondSecurityInterest(int|string $value = null)
 * @method static bool isSecondAfterDSH(int|string $value = null)
 * @method static bool isThirdMortgage(int|string $value = null)
 * @method static bool isThirdSecurityInterest(int|string $value = null)
 * @method static bool isUnregisteredMortgage(int|string $value = null)
 */
class SecurityPriority extends Enum
{
    protected static function values(): array
    {
        return [
            'firstMortgage' => 'First Mortgage',
            'firstSecurityInterest' => 'First Security Interest',
            'nonStandardSecurityInterest' => 'Non Standard Security Interest',
            'registeredSecurity' => 'Registered Security',
            'secondMortgage' => 'Second Mortgage',
            'secondSecurityInterest' => 'Second Security Interest',
            'secondAfterDSH' => 'Second after DSH',
            'thirdMortgage' => 'Third Mortgage',
            'thirdSecurityInterest' => 'Third Security Interest',
            'unregisteredMortgage' => 'Unregistered Mortgage',
        ];
    }

    public function isMortgage(): bool
    {
        return in_array($this->value, [
            static::firstMortgage(),
            static::secondMortgage(),
            static::thirdMortgage(),
            static::unregisteredMortgage(),
        ]);
    }
}
