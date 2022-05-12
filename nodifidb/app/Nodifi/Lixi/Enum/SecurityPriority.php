<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self firstMortgage()
 * @method static self registeredSecurity()
 * @method static self secondafterDSH()
 * @method static self secondMortgage()
 * @method static self thirdMortgage()
 * @method static self unregisteredMortgage()
 *
 * @method static self isFirstMortgage(int|string $value = null)
 * @method static self isRegisteredSecurity(int|string $value = null)
 * @method static self isSecondafterDSH(int|string $value = null)
 * @method static self isSecondMortgage(int|string $value = null)
 * @method static self isThirdMortgage(int|string $value = null)
 * @method static self isUnregisteredMortgage(int|string $value = null)
 */
class SecurityPriority extends Enum
{
    protected static function values(): array
    {
        return [
            'firstMortgage' => 'First Mortgage',
            'registeredSecurity' => 'Registered Security',
            'secondafterDSH' => 'Second after DSH',
            'secondMortgage' => 'Second Mortgage',
            'thirdMortgage' => 'Third Mortgage',
            'unregisteredMortgage' => 'Unregistered Mortgage',
        ];
    }
}
