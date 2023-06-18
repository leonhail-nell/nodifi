<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self soleTrader()
 * @method static self partnership()
 * @method static self company()
 * @method static self trust()
 * @method static bool isSoleTrader(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isTrust(int|string $value = null)
 */
class EntityType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'soleTrader' => 'sole_trader',
            'partnership' => 'partnership',
            'company' => 'company',
            'trust' => 'trust',
        ];
    }
}
