<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self firstMortgage()
 * @method static self registeredSecurity()
 * @method static self secondMortgage()
 * @method static self secondAfterDSH()
 * @method static self thirdMortgage()
 * @method static self unregisteredMortgage()
 *
 * @method static bool isFirstMortgage(int|string $value = null)
 * @method static bool isRegisteredSecurity(int|string $value = null)
 * @method static bool isSecondMortgage(int|string $value = null)
 * @method static bool isSecondAfterDSH(int|string $value = null)
 * @method static bool isThirdMortgage(int|string $value = null)
 * @method static bool isUnregisteredMortgage(int|string $value = null)
 */
class SecurityPriority extends Enum
{
    protected static function values(): array
    {
        return [
            'firstMortgage' => 'First Mortgage',
            'registeredSecurity' => 'Registered Security',
            'secondMortgage' => 'Second Mortgage',
            'secondAfterDSH' => 'Second after DSH',
            'thirdMortgage' => 'Third Mortgage',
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
