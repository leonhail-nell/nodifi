<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self familyTrust()
 * @method static self tradingTrust()
 * @method static self propertyTrust()
 * @method static bool isFamilyTrust(int|string $value = null)
 * @method static bool isTradingTrust(int|string $value = null)
 * @method static bool isPropertyTrust(int|string $value = null)
 */
class TrustType extends Enum
{
    protected static function values(): array
    {
        return [
            'familyTrust' => 'FAMILY_TRUST',
            'tradingTrust' => 'TRADING_TRUST',
            'propertyTrust' => 'PROPERTY_TRUST',
        ];
    }
}
